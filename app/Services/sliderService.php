<?php

namespace App\Services;
use App\Repositories\SliderRepository;

class SliderService
{
 protected $sliderRepository;

     public function __construct(SliderRepository $sliderRepository)
   {
       $this->sliderRepository = $sliderRepository;
   }

   public function saveSlider(array $data,$photo = null ){
    return $this->sliderRepository->saveSlider($data,$photo);
   }

   public function getAllSliders(){
       return $this->sliderRepository->getAllSliders();
   }

   public function getSliderById($id){
       return $this->sliderRepository->findSliderById($id);
   }

   public function updateSlider($id, array $data, $photo = null){
       return $this->sliderRepository->updateSlider($id, $data, $photo);
   }

   public function deleteSlider($id){
       return $this->sliderRepository->deleteSlider($id);
   }
}