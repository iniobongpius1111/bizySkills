<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Enrollment;
class EnrollmentController extends Controller {
 public function create(){ return view('enrollment.form');}
 public function store(Request $request){
   Enrollment::create($request->all());
   return redirect()->route('enrollment.success');
 }
}
