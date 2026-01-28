<?php

namespace App\Services;
use App\Repositories\CategoryRepository;

class CategoryService
{
 protected $categoryRepository;

     public function __construct(CategoryRepository $categoryRepository)
   {
       $this->categoryRepository = $categoryRepository;
   }

   public function saveCategory(array $data,$photo = null ){
    return $this->categoryRepository->saveCategory($data,$photo);
   }

   public function getAllCategories(){
       return $this->categoryRepository->getAllCategories();
   }

   public function getCategoryById($id){
       return $this->categoryRepository->findCategoryById($id);
   }

   public function updateCategory($id, array $data, $photo = null){
       return $this->categoryRepository->updateCategory($id, $data, $photo);
   }

   public function deleteCategory($id){
       return $this->categoryRepository->deleteCategory($id);
   }
}