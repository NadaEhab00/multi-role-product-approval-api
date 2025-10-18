<?php

namespace App\Traits;

trait ApiResponseTrait
{
    
     // Success Response
     
    protected function successResponse($data = null, $message = 'Operation successful', $code = 200)
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data,
        ], $code);
    }

    
      //Error Response
    
    protected function errorResponse($message = 'Operation failed', $code = 400, $errors = null)
    {
        $response = [
            'success' => false,
            'message' => $message,
        ];

        if ($errors) {
            $response['errors'] = $errors;
        }

        return response()->json($response, $code);
    }

    
      //Not Found Response
    
    protected function notFoundResponse($message = 'Resource not found')
    {
        return $this->errorResponse($message, 404);
    }

   
    //Unauthorized Response
     
    protected function unauthorizedResponse($message = 'Unauthorized access')
    {
        return $this->errorResponse($message, 403);
    }

    
     //Validation Error Response
     
    protected function validationErrorResponse($errors, $message = 'Validation failed')
    {
        return $this->errorResponse($message, 422, $errors);
    }

    
     //Created Response
     
    protected function createdResponse($data = null, $message = 'Resource created successfully')
    {
        return $this->successResponse($data, $message, 201);
    }
}