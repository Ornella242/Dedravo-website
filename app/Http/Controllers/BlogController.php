<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Blog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class BlogController extends Controller
{
    public function index(){
        $blogs = Blog::all();
        $firstTwoSentences = [];

        // Parcourir chaque blog pour découper les descriptions en phrases
        foreach ($blogs as $blog) {
            $sentences = explode('.', $blog->description); // Découpe la description en phrases
            $firstTwoSentences[$blog->id] = implode('.', array_slice($sentences, 0, 2)); // Réassemble les deux premières phrases
        }
        return view ('frontend.blog',compact('blogs','firstTwoSentences'));
    }


    public function indexAdmin(){
        $blogs = Blog::all();
        $firstTwoSentences = [];

        // Parcourir chaque blog pour découper les descriptions en phrases
        foreach ($blogs as $blog) {
            $sentences = explode('.', $blog->description); // Découpe la description en phrases
            $firstTwoSentences[$blog->id] = implode('.', array_slice($sentences, 0, 1)); // Réassemble les deux premières phrases
        }
        return view ('dashboard.blogs',compact('blogs','firstTwoSentences'));
    }

    public function store(Request $request)
    {
          /** @var \App\Models\User $user */
          $user = auth()->user();
          // Vérification des permissions de l'utilisateur
         if ($user->hasPermission('ajout_des_blogs')) {
            $request->validate([
                'titre' => 'required|string|max:255',
                'description' => 'required|string',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            ]);

            $imagePath = null;
            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $imageName = time() . '_' . $image->getClientOriginalName();
                $image->move(public_path('img/article'), $imageName);
                $imagePath = $imageName;
            }


            $blog = new Blog();
            $blog->titre = $request->input('titre');
            $blog->description = $request->input('description');
            $blog->image = $imagePath;
            $blog->created_by = Auth::user()->id;
            $blog->user_id = Auth::user()->id;
            $blog->save();
            // dd($blog);
            return redirect()->back()->with('success', 'Post créé avec succès !');
         }else{
            return redirect()->route('blogs')->with('error', 'Vous n\'avez pas la permission d\'ajouter un blog');
         }

    }

    public function update(Request $request, $id)
    {
           /** @var \App\Models\User $user */
           $user = auth()->user();
           // Vérification des permissions de l'utilisateur
          if ($user->hasPermission('modification_des_blogs')) {
            $request->validate([
                'titre' => 'required|string|max:255',
                'description' => 'required|string',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            ]);


            $blog = Blog::findOrFail($id);

            $imagePath = $blog->image; // Garder l'image existante

            if ($request->hasFile('image')) {
                // Supprimer l'ancienne image si une nouvelle est uploadée
                if ($imagePath) {
                    $oldImagePath = public_path('img/article/') . $imagePath;
                    if (file_exists($oldImagePath)) {
                        unlink($oldImagePath);
                    }
                }

                $image = $request->file('image');
                $imageName = time() . '_' . $image->getClientOriginalName();
                $image->move(public_path('img/article'), $imageName);
                $imagePath = $imageName;
            }

            $blog->update([
                'titre' => $request->input('titre'),
                'description' => $request->input('description'),
                'image' => $imagePath,
            ]);

            return redirect()->back()->with('success', 'Post mis à jour avec succès !');
          }else{
            return redirect()->route('blogs')->with('error', 'Vous n\'avez pas la permission de modifier un blog');
          }

    }


    public function destroy(Blog $blog)
    {
           /** @var \App\Models\User $user */
           $user = auth()->user();
           // Vérification des permissions de l'utilisateur
          if ($user->hasPermission('suppression_des_blogs')) {
            // Supprimer l'image associée si elle existe
            if ($blog->image) {
                Storage::delete($blog->image);
            }
            // Supprimer le blog de la base de données
            $blog->delete();
            return redirect()->back()->with('success', 'Post supprimé avec succès !');
          }else{
            return redirect()->route('blogs')->with('error', 'Vous n\'avez pas la permission de supprimer un blog');
          }
    }

    public function show($id, $slug)
    {
        $blog = Blog::findOrFail($id);
        $words = explode(' ', $blog->titre); // Découpe le titre en mots
        $truncatedTitle = implode(' ', array_slice($words, 0, 6)); // Récupère les 5 premiers mots
        if (count($words) > 6) {
            $truncatedTitle .= '...'; // Ajoute des points de suspension si le titre dépasse 5 mots
        }
        // Vérifiez que le slug correspond au titre actuel du blog
        if ($blog->slug !== $slug) {
            // Rediriger l'utilisateur vers le slug correct
            return redirect()->route('details-post', ['id' => $blog->id, 'slug' => $blog->slug], 301);
        }
        $canonicalUrl = route('details-post', ['id' => $blog->id, 'slug' => $blog->slug]);
        $description = substr($blog->description, 0, 160);
        if (strlen($blog->description) > 160) {
            $description .= '...'; // Ajoute des points de suspension si le contenu dépasse 160 caractères
        }

        return view('frontend.details-post', compact('blog', 'truncatedTitle','canonicalUrl','description'));
    }
}
