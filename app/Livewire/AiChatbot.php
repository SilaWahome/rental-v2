<?php
 
 namespace App\Livewire;
 
 use Livewire\Component;
 use App\Traits\HandlesAiChat;
 
 class AiChatbot extends Component
 {
     use HandlesAiChat;
 
     public function mount()
     {
         $this->initializeChat();
     }
 
     public function render()
     {
         return view('livewire.ai-chatbot');
     }
 }
