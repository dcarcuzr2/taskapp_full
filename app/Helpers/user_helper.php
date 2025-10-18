<?php

use App\Models\UserModel;

if (!function_exists('current_user')) {
    /**
     * Retorna el usuario logueado o null si no hay sesión
     */
    function current_user()
    {
        $session = \Config\Services::session();
        $userId = $session->get('user_id');

        if ($userId) {
            $userModel = new UserModel();
            return $userModel->find($userId);
        }

        return null;
    }
}
