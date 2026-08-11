<?php

namespace App\Http\Controllers;

use App\Helpers\MessageCode;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;

class BaseController extends Controller
{
    /**
     * Send a success response.
     *
     * @param mixed $result
     * @param string $message
     * @return \Illuminate\Http\JsonResponse
     */
    public function sendResponse($result, $responseCode = 200, $responseMessage = 'Unknown Response Code', $code = 200): JsonResponse
    {
        $responseMessage = MessageCode::$messageCode[$responseCode] ?? $responseMessage;

        $response = [
            'success'   => true,
            'code'      => $responseCode,
            'message'   => $responseMessage,
            'result'    => $result,
        ];

        return response()->json($response, $code);
    }

    /**
     * Send an error response.
     *
     * @param string $error
     * @param array $errorMessages
     * @param int $code
     * @return \Illuminate\Http\JsonResponse
     */
    public function sendError($result, $responseCode = 500, $responseMessage = 'Unknown Response Code', $code = 500): JsonResponse
    {
        $responseMessage = MessageCode::$messageCode[$responseCode] ?? $responseMessage;

        $response = [
            'success'   => false,
            'code'      => $responseCode,
            'message'   => $responseMessage,
            'errors'    => $result,
        ];

        return response()->json($response, $code);
    }

    /**
     * Log an exception and return a generic 500 error (no message leakage).
     */
    public function sendErrorFromException(Throwable $th): JsonResponse
    {
        Log::error($th->getMessage(), ['exception' => $th]);

        return $this->sendError('Terjadi kesalahan pada server.');
    }

    /**
     * Apply sortBy/sortType from query params with column whitelist.
     *
     * @param \Illuminate\Database\Eloquent\Builder|\Illuminate\Database\Query\Builder $query
     * @param array<string> $allowedColumns
     * @return \Illuminate\Database\Eloquent\Builder|\Illuminate\Database\Query\Builder
     */
    protected function applySort($query, Request $request, array $allowedColumns)
    {
        $sortBy = $request->sortBy;
        $sortType = strtolower((string) $request->sortType) === 'desc' ? 'DESC' : 'ASC';

        if ($sortBy && in_array($sortBy, $allowedColumns, true)) {
            return $query->orderBy($sortBy, $sortType);
        }

        return $query->orderBy('id', 'DESC')->orderBy('created_at', 'DESC');
    }
}
