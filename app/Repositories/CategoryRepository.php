<?php

namespace App\Repositories;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Traits\fileUploadTrait;
use App\Models\Category;

class CategoryRepository
{

    use fileUploadTrait;  //use the filUploadTrait

    
  public function saveCategory($data, $photo)
  {
    //handle file upload
    if($photo){
        $data['image'] = $this->uploadFile($photo, 'category', null);
    }

      return Category::create($data);
  }

  public function getAllCategories(){
      return Category::latest()->get();
  }

  public function findCategoryById($id){
      return Category::findOrFail($id);
  }

  public function updateCategory($id, $data, $photo){
      $category = Category::findOrFail($id);
      if($photo){
          $data['image'] = $this->uploadFile($photo, 'category', $category->image);
      }
      $category->update($data);
      return $category;
  }

  public function deleteCategory($id){
      $category = Category::findOrFail($id);
      if($category->image && file_exists(public_path($category->image))){
          unlink(public_path($category->image));
      }
      $category->delete();
      return true;
  }
}