<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * AuthFilter
 * 
 * Filter untuk memeriksa apakah user sudah login
 * Jika belum login, redirect ke halaman login
 */
class AuthFilter implements FilterInterface
{
    /**
     * Do whatever processing this filter needs to do.
     * By default it should not change the request or response,
     * but that hypothesis is up to the filter author to refute.
     */
    public function before(RequestInterface $request, $arguments = null)
    {
        // Jika session logged_in belum ada, redirect ke login
        if (!session()->get('logged_in')) {
            return redirect()->to('/auth/login');
        }

        return null;
    }

    /**
     * Allows after filters to inspect and modify the response
     * object as needed. This method does not need to do anything
     * and can be left empty.
     */
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Nothing to do here
    }
}
