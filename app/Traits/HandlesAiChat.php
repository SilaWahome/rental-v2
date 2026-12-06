<?php
 
 namespace App\Traits;
 
 use App\Services\DeepSeekService;
 use Illuminate\Support\Facades\Auth;
 
 trait HandlesAiChat
 {
     public bool $isOpen = true;
     public string $prompt = '';
     public array $messages = [];
 
     public function initializeChat()
     {
         if (!Auth::user()?->isAdmin()) {
             $this->isOpen = false;
             return;
         }
 
         $this->messages[] = [
             'role' => 'assistant',
             'content' => 'Hello! I am your AI Assistant. How can I help you automate tasks today? For example, you can say "Create a tenant named John Doe with phone 0712345678".'
         ];
     }
 
     public function toggleChat()
     {
         if (!Auth::user()?->isAdmin()) return;
         $this->isOpen = !$this->isOpen;
     }
 
     public function submit()
     {
         if (!Auth::user()?->isAdmin()) return;
         if (blank($this->prompt)) {
             return;
         }
 
         $this->messages[] = [
             'role' => 'user',
             'content' => $this->prompt,
         ];
 
         $userPrompt = $this->prompt;
         $this->prompt = '';
 
         $service = app(DeepSeekService::class);
         $response = $service->processMessage($userPrompt, $this->messages);
 
         $this->messages[] = [
             'role' => 'assistant',
             'content' => $response,
         ];
 
         $this->dispatch('message-processed');
     }
 }
