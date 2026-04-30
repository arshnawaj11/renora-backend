<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\HomepageSetting;
use Illuminate\Http\Request;

class HomepageController extends Controller
{
    public function index()
    {
        $homepage = HomepageSetting::first();

        if (!$homepage) {
            $homepage = HomepageSetting::create([
                'hero_title' => 'Minimal Streetwear, Maximum Identity',
                'hero_subtitle' => 'Built for dreamers who wear confidence every day.',
                'hero_video' => '/videos/hero.mp4',
                'hero_button_text' => 'Shop Now',
                'hero_button_link' => '/shop',

                'drop_label' => 'Featured Renora Drop',
                'drop_title' => 'Latest Drop',
                'drop_subtitle' => 'Explore the newest Renora release.',
                'drop_video' => '/videos/concept.mp4',

                'genesis_title' => 'The Genesis Room',
                'genesis_subtitle' => 'Step inside the future of minimal streetwear.',

                'manifesto_title' => 'Our Manifesto',
                'manifesto_description' => 'Renora is more than streetwear — it’s a movement.',
                'manifesto_image' => '/img/tshirt41.png',

                'reviews_title' => 'What People Say About Renora',
                'reviews_subtitle' => 'Real voices from the Renora community.',

                'bestsellers_title' => 'RENORA BEST SELLERS',
                'bestsellers_subtitle' => 'Discover the most loved designs.',
                'bestsellers_background_type' => 'none',
                'bestsellers_background_image' => null,
                'bestsellers_background_video' => null,
            ]);
        }

        return response()->json($homepage);
    }

    public function update(Request $request)
    {
        $homepage = HomepageSetting::first();

        if (!$homepage) {
            $homepage = HomepageSetting::create([]);
        }

        $data = $request->only([
            'hero_title',
            'hero_subtitle',
            'hero_button_text',
            'hero_button_link',

            'drop_label',
            'drop_title',
            'drop_subtitle',

            'genesis_title',
            'genesis_subtitle',

            'manifesto_title',
            'manifesto_description',

            'reviews_title',
            'reviews_subtitle',

            'bestsellers_title',
            'bestsellers_subtitle',
            'bestsellers_background_type',
        ]);

        if ($request->hasFile('hero_video_file')) {
            $path = $request->file('hero_video_file')->store('homepage/videos', 'public');
            $data['hero_video'] = '/storage/' . $path;
        }

        if ($request->hasFile('drop_video_file')) {
            $path = $request->file('drop_video_file')->store('homepage/videos', 'public');
            $data['drop_video'] = '/storage/' . $path;
        }

        if ($request->hasFile('manifesto_image_file')) {
            $path = $request->file('manifesto_image_file')->store('homepage/images', 'public');
            $data['manifesto_image'] = '/storage/' . $path;
        }

        if ($request->hasFile('bestsellers_background_image_file')) {
            $path = $request->file('bestsellers_background_image_file')->store('homepage/images', 'public');
            $data['bestsellers_background_image'] = '/storage/' . $path;
        }

        if ($request->hasFile('bestsellers_background_video_file')) {
            $path = $request->file('bestsellers_background_video_file')->store('homepage/videos', 'public');
            $data['bestsellers_background_video'] = '/storage/' . $path;
        }

        $homepage->update($data);

        return response()->json([
            'message' => 'Homepage updated successfully',
            'data' => $homepage->fresh(),
        ]);
    }
}