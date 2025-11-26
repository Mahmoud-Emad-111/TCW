<?php

namespace App\Http\Controllers;

use App\Helpers\MyApp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;

class OpenAiController extends Controller
{
    public function useCases(): array
    {
        return [
            'product_description'  => 'Product Description',
            'brand_name'           => 'Brand Name',
            'email'                => 'Email',
            'email_reply'          => 'Email Reply',
            'review_feedback'      => 'Review Feedback',
            'blog_idea'            => 'Blog Idea & Outline',
            'blog_writing'         => 'Blog Section Writing',
            'business_idea'        => 'Business Ideas',
            'business_idea_pitch'  => 'Business Idea Pitch',
            'proposal_later'       => 'Proposal Later',
            'cover_letter'         => 'Cover Letter',
            'call-to_action'       => 'Call to Action',
            'job_description'      => 'Job Description',
            'legal_agreement'      => 'Legal Agreement',
            'social_ads'           => 'Facebook, Twitter, Linkedin Ads',
            'google_ads'           => 'Google Search Ads',
            'post_idea'            => 'Post & Caption Ideas',
            'police_general_dairy' => 'Police General Dairy',
            'comment_reply'        => 'Comment Reply',
            'birthday_wish'        => 'Birthday Wish',
            'seo_meta'             => 'SEO Meta Description',
            'seo_title'            => 'SEO Meta Title',
            'song_lyrics'          => 'Song Lyrics',
            'story_plot'           => 'Story Plot',
            'review'               => 'Review',
            'testimonial'          => 'Testimonial',
            'video_des'            => 'Video Description',
            'video_idea'           => 'Video Idea',
            'php_code'             => 'PHP Code',
            'python_code'          => 'Python Code',
            'java_code'            => 'Java Code',
            'javascript_code'      => 'Javascript Code',
            'dart_code'            => 'Dart Code',
            'swift_code'           => 'Swift Code',
            'c_code'               => 'C Code',
            'c#_code'              => 'C# Code',
            'mysql_query'          => 'MySQL Query',
            'about_us'             => 'About Us',
        ];
    }

    public function index(): \Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Contracts\Foundation\Application
    {
        $data = [
            'use_cases' => $this->useCases(),
        ];
        if (auth()->user()->type == 'admin') {
            return view('admin.pages.open_ai_assistant.index', $data);
        } else {
            return view('instructor.pages.open_ai_assistant.index', $data);
        }
    }


    public function generateContent(Request $request)
    {
        $request->validate([
            'prompt' => 'required',
            'length' => 'required',
        ]);
        $openAiConfig = MyApp::getConfig('open_ai',true);

        try {

            // $api_key = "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";
            $api_key = $openAiConfig->config_value['server_key'];
            $url     = 'https://api.openai.com/v1/completions';

            $headers = [
                'Content-type'  => 'application/json',
                'Authorization' => "Bearer $api_key",
            ];

            $body    = [
                'model'       => 'gpt-3.5-turbo-instruct',
                'prompt'      => $request->prompt,
                'max_tokens'  => (int) $request->length,
                'temperature' => 1,
                'n'           => (int) $request->variants,
            ];

            $result  = curlRequest($url, json_encode($body), 'POST', $headers, true);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()]);
        }

        try {
            if (! (arrayCheck('choices', $result) && count($result['choices']) > 0 && arrayCheck('text', $result['choices'][0]))) {
                return response()->json([
                    'error' => 'Something went wrong. Please try again.',
                ]);
            }
            $data = str_replace("\n", '<br>', $result['choices'][0]['text']);

            return response()->json([
                'content' => $data,
                'success' => 1,
            ]);
        } catch (\Exception $e) {
        }
    }

}
