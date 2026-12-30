<?php

namespace App\Http\Controllers;

use App\Services\ContactCardService;
use Illuminate\Http\Response;
use Illuminate\View\View;

class ContactCardController extends Controller
{
    public function __construct(
        private readonly ContactCardService $contactCardService,
    ) {}

    public function show(string $token): Response|View
    {
        $employee = $this->contactCardService->findActiveByToken($token);

        if ($this->contactCardService->shouldServeVcard($employee)) {
            return $this->contactCardService->vcardResponse($employee);
        }

        return view('contact-cards.show', compact('employee'));
    }

    public function downloadVcard(string $token): Response
    {
        $employee = $this->contactCardService->findActiveByToken($token);

        return $this->contactCardService->vcardResponse($employee);
    }
}
