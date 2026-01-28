<?php

namespace App\Repositories;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Traits\fileUploadTrait;
use App\Models\Slider;

class SliderRepository
{

    use fileUploadTrait;  //use the filUploadTrait

    
  public function saveSlider($data, $photo)
  {
    //handle file upload
    if($photo){
        $data['slider_image'] = $this->uploadFile($photo, 'slider', null);
    }

      return Slider::create($data);
  }

  public function getAllSliders(){
      return Slider::latest()->get();
  }

  public function findSliderById($id){
      return Slider::findOrFail($id);
  }

  public function updateSlider($id, $data, $photo){
      $slider = Slider::findOrFail($id);
      if($photo){
          $data['slider_image'] = $this->uploadFile($photo, 'slider', $slider->slider_image);
      }
      $slider->update($data);
      return $slider;
  }

  public function deleteSlider($id){
      $slider = Slider::findOrFail($id);
      if($slider->slider_image && file_exists(public_path($slider->slider_image))){
          unlink(public_path($slider->slider_image));
      }
      $slider->delete();
      return true;
  }
}