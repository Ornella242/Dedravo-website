<?php

namespace App\Http\Controllers;

use App\Models\FaqAdmin;
use Illuminate\Http\Request;

class FaqAdminController extends Controller
{
    public function Faq(){
        $faqAs = FaqAdmin::all();
        // dd($faqAs);
        return view('dashboard.faq', compact('faqAs'));
    }

    public function getFaqsByCategory($category)
    {
        // return response()->json($category);
        // Récupère les FAQ pour la catégorie demandée, incluant l'image
        $faqs = FaqAdmin::where('categorie', $category)->get(['question', 'reponse', 'image']);
        // dd($faqs);
        // $faqs = $faqs->map(function($faq) {
        //     $faq->image = url('public/img/faqAdmin/' . $faq->image); // Crée une URL complète pour l'image
        //     return $faq;
        // });
        // Retourne les données en JSON
        return response()->json($faqs);
        return view('dashboard.faq', compact('faqs'));
    }

    public function store(Request $request)
    {

            $request->validate([
                'categorie' =>'required|string|max:255',
                'question' => 'required|string|max:255',
                'reponse' => 'required|string',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            ]);

            $imagePath = null;
            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $imageName = time() . '_' . $image->getClientOriginalName();
                $image->move(public_path('img/faqAdmin'), $imageName);
                $imagePath = $imageName;
            }


            $faqAdmin = new FaqAdmin();
            $faqAdmin->categorie = $request->input('categorie');
            $faqAdmin->question = $request->input('question');
            $faqAdmin->reponse = $request->input('reponse');
            $faqAdmin->image = $imagePath;

            $faqAdmin->save();
            // dd($faqAdmin);
            return redirect()->back()->with('success', 'Faq créé avec succès !');


    }

}
