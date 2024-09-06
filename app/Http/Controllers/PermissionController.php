<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Permission;

class PermissionController extends Controller
{
    public function listPermissions(){
        $permissions = Permission::all();
        // $permissions = Permission::get();
        return view('dashboard.permissions',compact('permissions'));
    }

    public function ajouterPermission(Request $request) {

        $request->validate([
            'type' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'description' => 'required|string|max:255'
        ]);

        $name = $request->input('name');
        $slug = strtolower(str_replace(' ', '_', $name));

        // Création d'un nouvel utilisateur
        $permission = new Permission();
        $permission->type = $request->input('type');
        $permission->name = $slug;
        $permission->description = $request->input('description');

        // Sauvegarder le nouvel utilisateur
        $permission->save();
            return redirect()->route('listPermissions')->with('success', 'Permission créée avec succès' );


          /** @var \App\Models\User $user */
        //  $user = auth()->user();

        //  if ($user->hasPermission('créer_permission')) {

        //  }else{

        //      return redirect()->route('listPermissions')->with('error', 'Vous n\'avez pas la permission de créer une permission.');
        //  }


    }

    public function modifierPermission(Request $request, $id){
        $request->validate([
            'type' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'description' => 'required|string|max:255'
        ]);
        $permission = Permission::findOrFail($id);

        $name = $request->input('name');
        $slug = strtolower(str_replace(' ', '_', $name));

        $permission->type = $request->input('type');
        $permission->name = $slug;
        $permission->description = $request->input('description');

        // Sauvegarder les changements
        $permission->save();
        return redirect()->route('listPermissions')->with('success', 'Permission mise à jour avec succès!');


          /** @var \App\Models\User $user */
        //   $user = auth()->user();
        //   if ($user->hasPermission('modifier_permission')) {

        // }else{
        //       return redirect()->route('listPermissions')->with('error', 'Vous n\'avez pas la permission de modifier une permission.');
        //   }

    }

    public function supprimerPermission($id)
    {
        // Trouver le permission par son id
             $permission = Permission::find($id);
         // Vérifier si le permission existe
            if (!$permission) {
                  return redirect()->route('listPermissions')->with('error', 'Permission non trouvée.');
            }
        // Supprimer le permission
            $permission->delete();
        // Rediriger avec un message de succès
            return redirect()->route('listPermissions')->with('success', 'Permission supprimée avec succès.');

          /** @var \App\Models\User $user */
        //   $user = auth()->user();
        //   if ($user->hasPermission('supprimer_permission')) {
        // }else{
        //       return redirect()->route('listPermissions')->with('error', 'Vous n\'avez pas la permission de supprimer une permission.');
        //   }

    }
}
