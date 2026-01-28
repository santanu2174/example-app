<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Slider;
use App\Services\SliderService;
use App\Http\Requests\sliderRequest;


class SliderController extends Controller
{
    protected $sliderService;

    public function __construct(SliderService $sliderService)
    {
        $this->sliderService = $sliderService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       $sliders = $this->sliderService->getAllSliders();
       return view('backned.admin.slider.index', compact('sliders'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backned.admin.slider.create');
    }

    /**
     * Store a newly created resource in storage.
     */

    /**
     * Store a newly created resource in storage.
     */
    public function store(sliderRequest $request)
    {
        $validated = $request->validated();

        $data = [
            'slider_title' => $validated['title'],
            'short_description' => $validated['short_description'],
            'video_url' => $validated['video_url'],
        ];

        $this->sliderService->saveSlider($data, $request->file('image'));
        return redirect()->back()->with('success', 'Slider created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $slider = $this->sliderService->getSliderById($id);
        return view('backned.admin.slider.edit', compact('slider'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(sliderRequest $request, string $id)
    {
        $validated = $request->validated();

        $data = [
            'slider_title' => $validated['title'],
            'short_description' => $validated['short_description'],
            'video_url' => $validated['video_url'],
        ];

        $this->sliderService->updateSlider($id, $data, $request->file('image'));
        return redirect()->back()->with('success', 'Slider updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
         $this->sliderService->deleteSlider($id);
        return redirect()->back()->with('success', 'Slider deleted successfully');
    }
}
