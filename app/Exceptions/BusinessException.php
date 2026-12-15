<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Erro de regra de negócio com mensagem amigável, em português, para o usuário.
 */
class BusinessException extends Exception
{
    /**
     * Resposta enviada ao navegador: 422 com a mensagem em JSON.
     */
    public function render(Request $request): JsonResponse
    {
        return response()->json(['message' => $this->getMessage()], 422);
    }
}
