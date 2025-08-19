<?php namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();
        $role = $session->get('role');

        if (!$role) {
            // Belum login
            return redirect()->to('/sign_in');
        }

        if ($arguments && !in_array($role, $arguments)) {
            // Role tidak sesuai, bisa redirect ke halaman lain atau forbidden
            return redirect()->to('/unauthorized');  // buat route ini sesuai kebutuhan
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Tidak perlu action setelah request
    }
}
