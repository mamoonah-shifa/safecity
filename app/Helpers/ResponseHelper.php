<?php

namespace App\Helpers;

use Illuminate\Http\Response; // Import the Response class

class ResponseHelper
{
    /**
     * Return a success response.
     *
     * @param mixed $result Data to be returned.
     * @param string $message Success message.
     * @param int $code HTTP status code.
     * @return \Illuminate\Http\JsonResponse
     */
    public static function sendResponse($result, $message, $code = Response::HTTP_OK)
    {
        $response = [
            'success' => true,
            'data'    => $result,
            'message' => $message,
        ];

        return response()->json($response, $code);
    }

    /**
     * Return an error response.
     *
     * @param string $error Error message.
     * @param array $errorMessages Detailed error messages (optional).
     * @param int $code HTTP status code.
     * @return \Illuminate\Http\JsonResponse
     */
    public static function sendError($error, $errorMessages = [], $code = Response::HTTP_NOT_FOUND)
    {
        $response = [
            'success' => false,
            'message' => $error,
        ];

        if (!empty($errorMessages)) {
            $response['errors'] = $errorMessages;
        }

        return response()->json($response, $code);
    }

    /**
     * Return a bad request response.
     *
     * @param array $responseData Detailed error data (optional).
     * @param int $code HTTP status code.
     * @return \Illuminate\Http\JsonResponse
     */
    public static function sendBadRequest($responseData = [], $code = Response::HTTP_BAD_REQUEST)
    {
        $response = [
            'success' => false, // Explicitly mark as false for consistency
            'message' => 'Bad Request', // Default message
        ];

        if (!empty($responseData)) {
            $response['errors'] = $responseData;
            // If responseData contains a 'general' key, use it as the main message
            if (isset($responseData['general'][0])) {
                $response['message'] = $responseData['general'][0];
            }
        }

        return response()->json($response, $code);
    }
}
