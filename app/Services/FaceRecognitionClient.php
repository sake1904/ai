<?php

namespace App\Services;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;

class FaceRecognitionClient
{
    private string $baseUrl;
    private string $recognizePath;
    private string $startPath;
    private string $attendancePath;
    private int $timeout;
    private ?string $token;

    public function __construct()
    {
        $this->baseUrl = rtrim(config('face_recognition.base_url'), '/');
        $this->recognizePath = config('face_recognition.recognize_path');
        $this->startPath = config('face_recognition.start_path');
        $this->attendancePath = config('face_recognition.attendance_path');
        $this->timeout = (int) config('face_recognition.timeout');
        $this->token = config('face_recognition.token');
    }

    public function recognize(string $imagePath, ?string $studentId = null): array
    {
        $response = $this->request()
            ->attach('image', fopen($imagePath, 'r'), basename($imagePath))
            ->post($this->buildUrl($this->recognizePath), array_filter([
                'student_id' => $studentId,
            ]));

        return $response->json() ?? [];
    }

    public function attendance(): array
    {
        $response = $this->request()->get($this->buildUrl($this->attendancePath));

        return $response->json() ?? [];
    }

    public function start(): string
    {
        $response = $this->request()->get($this->buildUrl($this->startPath));

        return (string) $response->body();
    }

    private function request(): PendingRequest
    {
        $request = Http::timeout($this->timeout)->acceptJson();

        if (!empty($this->token)) {
            $request = $request->withToken($this->token);
        }

        return $request;
    }

    private function buildUrl(string $path): string
    {
        return $this->baseUrl . '/' . ltrim($path, '/');
    }
}
