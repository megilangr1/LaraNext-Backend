<?php

namespace App\Helpers;

class MainHelper
{
  public function paginatedResponse($paginator, $resource)
  {
    return [
      'data' => $resource::collection($paginator),
      'meta' => [
        'current_page' => method_exists($paginator, 'currentPage') ? $paginator->currentPage() : null,
        'last_page' => method_exists($paginator, 'lastPage') ? $paginator->lastPage() : null,
        'per_page' => $paginator->perPage(),
        'total' => method_exists($paginator, 'total') ? $paginator->total() : null,

        // 'next_cursor' => method_exists($paginator, 'nextCursor') ? optional($paginator->nextCursor())->encode() : null,
        // 'prev_cursor' =>  method_exists($paginator, 'previousCursor') ?  optional($paginator->previousCursor())->encode() : null,
      ]
    ];
  }
}
