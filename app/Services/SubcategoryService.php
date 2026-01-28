<?php

namespace App\Services;
use App\Repositories\SubcategoryRepository;

class SubcategoryService
{
    protected $subcategoryRepository;

    public function __construct(SubcategoryRepository $subcategoryRepository)
    {
        $this->subcategoryRepository = $subcategoryRepository;
    }

    public function saveSubcategory(array $data){
        // Auto-generate slug if not present or handle it here if consistent with controller logic
        if(isset($data['slug'])){
             $data['slug'] = strtolower(str_replace(' ', '-', $data['slug']));
        }
        return $this->subcategoryRepository->saveSubcategory($data);
    }

    public function getAllSubcategories(){
        return $this->subcategoryRepository->getAllSubcategories();
    }

    public function getSubcategoryById($id){
        return $this->subcategoryRepository->findSubcategoryById($id);
    }

    public function updateSubcategory($id, array $data){
         if(isset($data['slug'])){
             $data['slug'] = strtolower(str_replace(' ', '-', $data['slug']));
        }
        return $this->subcategoryRepository->updateSubcategory($id, $data);
    }

    public function deleteSubcategory($id){
        return $this->subcategoryRepository->deleteSubcategory($id);
    }
}
