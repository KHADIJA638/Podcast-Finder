<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\UtilisateurModel; // ✅ اسم الموديل بالحرف الكبير فالأول (PSR-4)
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Afficher la liste de tous les utilisateurs
     *
     * @OA\Get(
     *     path="/api/utilisateurs",
     *     summary="Afficher tous les utilisateurs",
     *     tags={"Utilisateurs"},
     *     @OA\Response(
     *         response=200,
     *         description="Liste des utilisateurs récupérée avec succès"
     *     )
     * )
     */
    public function index()
    {
        return UtilisateurModel::all();
    }
}
