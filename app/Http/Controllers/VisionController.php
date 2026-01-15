<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Google\Cloud\Vision\V1\Client\ImageAnnotatorClient;
use Google\Cloud\Vision\V1\Image;
use Google\Cloud\Vision\V1\Feature;
use Google\Cloud\Vision\V1\AnnotateImageRequest;
use Google\Cloud\Vision\V1\BatchAnnotateImagesRequest;

class VisionController extends Controller
{
    public function extractText(Request $request)
    {
        $request->validate([
            'image' => 'required|image', // Max size 5MB
        ]);

        $imagePath = $request->file('image')->getPathname();
        $imageContent = file_get_contents($imagePath);

        $vision = new ImageAnnotatorClient();

        // Step 1: Wrap image content
        $imageObj = (new Image())->setContent($imageContent);

        // Step 2: Set the feature to TEXT_DETECTION
        $feature = (new Feature())->setType(Feature\Type::TEXT_DETECTION);

        // Step 3: Create AnnotateImageRequest
        $annotateRequest = (new AnnotateImageRequest())
            ->setImage($imageObj)
            ->setFeatures([$feature]);

        // Step 4: Wrap in BatchAnnotateImagesRequest
        $batchRequest = (new BatchAnnotateImagesRequest())
            ->setRequests([$annotateRequest]);

        // Step 5: Call batchAnnotateImages()
        $response = $vision->batchAnnotateImages($batchRequest);

        // Step 6: Get text annotations
        $textAnnotations = $response->getResponses()[0]->getTextAnnotations();
        $text = $textAnnotations[0]->getDescription() ?? '';
        $text .= "END";
        $vision->close();

        // Normalize text
        $normalizedText = $text;
        $normalizedText = str_replace(["\r", "\n", "\t"], " ", $normalizedText);
        $normalizedText = preg_replace('/\s+/', ' ', $normalizedText); // multiple spaces → single
        $normalizedText = trim($normalizedText);

        $nid_text = [];

        // Extract text after "Name" and before "পিতা" using regex
        if (preg_match('/Name\s*[:\-]?\s*(.+?)পিতা/i', str_replace("\n", " ", $text), $matches)) {
            $nid_text['e_name'] = trim($matches[1]);
        }
        if (preg_match('/নাম\s*[:\-]?\s*(.+?)Name/i', str_replace("\n", " ", $text), $matches)) {
            $nid_text['b_name'] = trim($matches[1]);
        }
        if (preg_match('/পিতা\s*[:\-]?\s*(.+?)মাতা/i', str_replace("\n", " ", $text), $matches)) {
            $nid_text['f_name'] = trim($matches[1]);
        }
        if (preg_match('/মাতা\s*[:\-]?\s*(.+?)Date/i', str_replace("\n", " ", $text), $matches)) {
            $nid_text['m_name'] = trim($matches[1]);
        }
        if (preg_match('/Date of Birth\s*[:\-]?\s*(.+?)NID/i', str_replace("\n", " ", $text), $matches)) {
            $nid_text['dob'] = trim($matches[1]);
        }
        if (preg_match('/(Date of Birth|DOB|জন্ম তারিখ)\s*[:\-]?\s*([0-9]{2}[\/\-\s][A-Za-z0-9]{2,5}[\/\-\s][0-9]{4})/ui', $normalizedText, $matches)) {
            $nid_text['dob'] = trim($matches[2]);
        }

        if (preg_match('/\b(NID\s*No\.?|ID\s*No\.?)\s*[:\-]?\s*([0-9\s]{10,25})/i', $normalizedText, $matches)) {
            $nid_text['nid_no'] = preg_replace('/\s+/', '', $matches[2]);
        }

        $nidInfo = [
            'eng_name' => $nid_text['e_name'] ?? 'Not Found',
            'b_name' => $nid_text['b_name'] ?? 'Not Found',
            'f_name' => $nid_text['f_name'] ?? 'Not Found',
            'm_name' => $nid_text['m_name'] ?? 'Not Found',
            'dob' => $nid_text['dob'] ?? 'Not Found',
            'nid' => $nid_text['nid_no'] ?? 'Not Found',
        ];

        // Redirect if name, nid, or birth date not found
        if ($nidInfo['eng_name'] === 'Not Found' || $nidInfo['nid'] === 'Not Found' || $nidInfo['dob'] === 'Not Found') {
            return redirect('/')->with('error', 'আপনার ছবি থেকে তথ্য সঠিকভাবে পাওয়া যায়নি। দয়া করে স্পষ্ট ছবি দিয়ে আবার চেষ্টা করুন।');
        }

        return redirect('/')->with('nidInfo', $nidInfo)->with('text', $text);
    }
}
