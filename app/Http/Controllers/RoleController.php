<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Role;
use App\Models\User;
use App\Models\Permission;

class RoleController extends Controller
{

    public function listRoles(){

        $roles = Role::get();
        $permissions = Permission::get();
        $uniquePermissionTypes = $permissions->pluck('type')->unique();
        return view('dashboard.roles', compact('roles', 'permissions', 'uniquePermissionTypes'));
    }


    public function ajouterRole(Request $request) {

        $request->validate([
            'name' => 'required|string|max:255'
            // Ajoutez d'autres règles de validation au besoin
        ]);

        // Création d'un nouveau rôle
        $role = Role::create([
            'name' => $request->input('name')
        ]);

        // Récupérer les permissions sélectionnées
        $permissions = $request->input('permissions', []);

        // Trouver les identifiants des permissions sélectionnées
        $permissionIds = Permission::whereIn('name', $permissions)->pluck('id')->toArray();

        // Associer les permissions sélectionnées au rôle
        $role->permissions()->sync($permissionIds);

        return redirect()->route('listRoles')->with('success', 'Rôle créé avec succès');

        /** @var \App\Models\User $user */
        // $user = auth()->user();
        // if ($user->hasPermission('créer_role')) {


        // } else {
        //     return redirect()->route('listRoles')->with('error', 'Vous n\'avez pas la permission de créer un role.');
        // }
    }



    public function modifierRole(Request $request, $id) {
        $role = Role::findOrFail($id);

        // Valider les données de la requête
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        // Mettre à jour le nom du rôle
        $role->name = $request->input('name');
        $role->save();

        // Mettre à jour les permissions du rôle
        $permissions = $request->input('permissions', []);
        $permissionIds = Permission::whereIn('name', $permissions)->pluck('id');
        $role->permissions()->sync($permissionIds);

        return redirect()->route('listRoles')->with('success', 'Rôle modifié avec succès.');

         /** @var \App\Models\User $user */
        //  $user = auth()->user();
        //  if ($user->hasPermission('modifier_role')) {

        //  }else{
        //      return redirect()->route('listRoles')->with('error', 'Vous n\'avez pas la permission de modifier un role.');
        //  }

    }



    public function supprimerRole($id)
    {

         // Trouver le rôle par son id
        $role = Role::find($id);
        // Vérifier si le rôle existe
         if (!$role) {
              return redirect()->route('listRoles')->with('error', 'Rôle non trouvé.');
        }
        // Mettre à jour les utilisateurs associés à ce rôle
           User::where('role_id', $id)->update(['role_id' => null]); // ou un ID de rôle par défaut

        // Dissocier toutes les permissions associées au rôle
        $role->permissions()->detach();
        // Supprimer le rôle
        $role->delete();
         // Rediriger avec un message de succès
        return redirect()->route('listRoles')->with('success', 'Rôle supprimé avec succès.');

         /** @var \App\Models\User $user */
        //  $user = auth()->user();
        //  if ($user->hasPermission('supprimer_role')) {
        //  }else{
        //      return redirect()->route('listRoles')->with('error', 'Vous n\'avez pas la permission de supprimer un role.');
        //  }

    }


    public function view($id)
    {

        $role = Role::with('permissions')->findOrFail($id);
        // dd($role);
        // Passer le rôle et ses permissions à la vue pour l'affichage
        return view('dashboard.roles', compact('role'));

         /** @var \App\Models\User $user */
        //  $user = auth()->user();
         // Vérification des permissions de l'utilisateur
        //  if ($user->hasPermission('lire_role')) {
        //      // Retourner une réponse d'erreur ou rediriger l'utilisateur
        //      return redirect()->route('listRoles')->with('error', 'Vous n\'avez pas la permission de lire un role.');
        //  }
        // Récupérer le rôle par son identifiant avec les permissions associées

    }

    public function showRolesWithUsers()
    {
        $roles = Role::with('users')->get(); // Récupère tous les rôles avec leurs utilisateurs
        return view('listRoles', compact('roles'));
    }
}
