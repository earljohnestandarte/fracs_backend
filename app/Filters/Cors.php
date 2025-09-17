<?php namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class Cors implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE, PATCH');
        header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');

        // If it's an OPTIONS request, exit early
        if ($request->getMethod(true) === 'OPTIONS') {
            exit(0);
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return $response;
    }
}
// this is the alternative code for cors filter if the above code does not work, pero if mabuang npd refer ra sa Filters.php naa ra documention sa fix dd2 
// namespace App\Filters;

// use CodeIgniter\Filters\FilterInterface;
// use CodeIgniter\HTTP\RequestInterface;
// use CodeIgniter\HTTP\ResponseInterface;

// class Cors implements FilterInterface
// {
//     public function before(RequestInterface $request, $arguments = null)
//     {
//         // Handle OPTIONS preflight requests
//         if ($request->getMethod(true) === 'OPTIONS') {
//             $response = service('response');
//             $response->setHeader('Access-Control-Allow-Origin', '*');
//             $response->setHeader('Access-Control-Allow-Methods', 'GET, POST, OPTIONS, PUT, DELETE');
//             $response->setHeader('Access-Control-Allow-Headers', 'Content-Type, Authorization, X-Requested-With');
//             $response->setStatusCode(200);
//             return $response;
//         }
//     }

//     public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
//     {
//         // Always add CORS headers
//         $response->setHeader('Access-Control-Allow-Origin', '*');
//         $response->setHeader('Access-Control-Allow-Methods', 'GET, POST, OPTIONS, PUT, DELETE');
//         $response->setHeader('Access-Control-Allow-Headers', 'Content-Type, Authorization, X-Requested-With');

//         return $response;
//     }
// }

