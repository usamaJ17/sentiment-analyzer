<?php

namespace App\Livewire;


use App\Models\Sentiment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Livewire\Component;

class SentimentAnalyzer extends Component
{
    public string $sentence = '';
    public ?string $result = null;

    public function analyze(): void
    {
        
        $this->validate([
            'sentence' => ['required', 'string', 'min:3'],
        ]);

        $url = env('AI_SERVICE_URL');

        try {
            $response  = Http::post($url . '/analyze', [
                'text' => $this->sentence,
            ]);
            if ($response->successful()) {
                $data = $response->json();
                $this->result = $data['label'] . ' (' . $data['score'] . '%)';
            } else {
                $this->result = 'Error: AI Service Failed';
            }
        } catch (\Exception $e) {
            $this->result = 'Error: Service Unreachable';
        }

        Sentiment::create([
            'user_id' => Auth::id(),
            'sentence' => $this->sentence,
            'result' => $this->result,
        ]);

        $this->reset('sentence');
    }

    public function render()
    {
        return view('livewire.sentiment-analyzer', [
            'history' => Sentiment::where('user_id', Auth::id())->latest()->get(),
        ]);
    }
}
