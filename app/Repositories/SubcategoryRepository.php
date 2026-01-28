<?php

namespace App\Repositories;
use App\Models\SubCategory;

class SubcategoryRepository
{
    public function saveSubcategory($data)
    {
        return SubCategory::create($data);
    }

    public function getAllSubcategories(){
        return SubCategory::latest()->get();
    }

    public function findSubcategoryById($id){
        return SubCategory::findOrFail($id);
    }

    public function updateSubcategory($id, $data){
        $subcategory = SubCategory::findOrFail($id);
        $subcategory->update($data);
        return $subcategory;
    }

    public function deleteSubcategory($id){
        $subcategory = SubCategory::findOrFail($id);
        $subcategory->delete();
        return true;
    }
}
