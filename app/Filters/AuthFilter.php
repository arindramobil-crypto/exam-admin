<?php
namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (!session()->get('admin_logged_in')) {
            if ($request->isAJAX()) {
                return service('response')->setStatusCode(401)->setJSON([
                    'success' => false,
                    'message' => 'Sesi login telah berakhir. Silakan login kembali.',
                ]);
            }
            return redirect()->to(base_url('auth/login'))->with('error', 'Silakan login terlebih dahulu.');
        }

        // Granular RBAC check if filter arguments are provided (e.g. auth:superadmin)
        if (!empty($arguments)) {
            $userRole     = strtolower(trim((string)session()->get('admin_role')));
            $allowedRoles = array_map(static fn($r) => strtolower(trim((string)$r)), (array)$arguments);

            if (!in_array($userRole, $allowedRoles, true)) {
                if ($request->isAJAX()) {
                    return service('response')->setStatusCode(403)->setJSON([
                        'success' => false,
                        'message' => 'Akses ditolak: Hak akses tidak mencukupi.',
                    ]);
                }
                return redirect()->to(base_url('dashboard'))
                    ->with('error', 'Akses ditolak: Fitur ini hanya dapat diakses oleh ' . strtoupper(implode(' / ', $allowedRoles)) . '.');
            }
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Do nothing
    }
}