<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\FeedBack;
use App\Models\User;
class FeedBackController extends Controller
{
    public function index(){
        $feedback = FeedBack::all();
        $feedback_data = [];
        foreach($feedback as $item){
            $sales_person = User::where('id' , $item->sales_man_id)->value('name');
            $feedback_data[] = [
                'id' => $item->id,
                'sales_man' => $sales_person,
                'feedback_type' => $item->feed_back_type,
                'subject' => $item->subject,
                'company_name' => $item->company_name,
                'city' => $item->city,
                'state' => $item->state,
                'detailed_feedback' => $item->detailed_feedback,
            ];
        }
        // return $feedback_data;
        return view('admin.feedback.index' , compact('feedback_data'));
    }
}
