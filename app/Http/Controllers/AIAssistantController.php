<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\Product;
use App\Models\AIConversation;

class AIAssistantController extends Controller
{
    public function chat(Request $request)
    {
        set_time_limit(300);
        $userMessage = $request->input('message');
        $sessionId = session()->getId();
        $userId = auth()->id();

        // Salva messaggio utente
        AIConversation::create([
            'session_id' => $sessionId,
            'user_id' => $userId,
            'message' => $userMessage,
            'role' => 'user'
        ]);

        // Recupera storico conversazione (ultimi 10 messaggi)
        $conversationHistory = AIConversation::where('session_id', $sessionId)
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get()
            ->reverse()
            ->map(function($msg) {
                return "{$msg->role}: {$msg->message}";
            })
            ->implode("\n");

        // Prendi tutti i prodotti
        $products = Product::all();
        
        // Crea lista prodotti dettagliata con ID
        $productsList = $products->map(function($product) {
            return "[ID:{$product->id}] {$product->name} - €{$product->price}\nDescrizione: {$product->description}";
        })->implode("\n\n");

        // Analizza preferenze utente dalla conversazione
        $userPreferences = $this->extractUserPreferences($conversationHistory);

        // Trova prodotti raccomandati
        $recommendedProducts = $this->getRecommendedProducts($products, $userMessage, $userPreferences);

        // Crea prompt avanzato
        $systemPrompt = $this->buildAdvancedPrompt(
            $productsList, 
            $conversationHistory, 
            $userMessage, 
            $userPreferences,
            $recommendedProducts
        );

        try {
            // Chiama Ollama
            $response = Http::timeout(180)->post('http://localhost:11434/api/generate', [
                'model' => 'phi3',
                'prompt' => $systemPrompt,
                'stream' => false
            ]);

            if ($response->successful()) {
                $aiResponse = $response->json()['response'];
                
                // Estrai product IDs dalla risposta AI
                $productIds = $this->extractProductIds($aiResponse);
                
                // Salva risposta AI con contesto
                AIConversation::create([
                    'session_id' => $sessionId,
                    'user_id' => $userId,
                    'message' => $aiResponse,
                    'role' => 'assistant',
                    'context' => [
                        'recommended_products' => $productIds,
                        'user_preferences' => $userPreferences
                    ]
                ]);
                
                // Prepara prodotti consigliati per il frontend
                $productsData = [];
                if (!empty($productIds)) {
                    $productsData = Product::whereIn('id', $productIds)
                        ->get()
                        ->map(function($product) {
                            return [
                                'id' => $product->id,
                                'name' => $product->name,
                                'price' => $product->price,
                                'image' => $product->img ? asset('images/products/' . $product->img) : null,
                                'url' => route('MyProductDetail', $product->id)
                            ];
                        });
                }
                
                return response()->json([
                    'success' => true,
                    'message' => $aiResponse,
                    'products' => $productsData,
                    'preferences' => $userPreferences
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Mi dispiace, al momento non riesco a rispondere. Riprova tra poco!'
                ], 500);
            }
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Servizio AI temporaneamente non disponibile. Contattaci direttamente!'
            ], 500);
        }
    }

    /**
     * Estrae preferenze utente dalla conversazione
     */
    private function extractUserPreferences($conversationHistory)
    {
        $preferences = [];
        
        // Cerca menzioni di livello
        if (stripos($conversationHistory, 'principiante') !== false || 
            stripos($conversationHistory, 'inizio') !== false) {
            $preferences['level'] = 'principiante';
        } elseif (stripos($conversationHistory, 'esperto') !== false || 
                  stripos($conversationHistory, 'professionist') !== false) {
            $preferences['level'] = 'esperto';
        } else {
            $preferences['level'] = 'intermedio';
        }
        
        // Cerca menzioni di budget
        preg_match('/(\d+)\s*€/', $conversationHistory, $matches);
        if (!empty($matches[1])) {
            $preferences['budget'] = (int)$matches[1];
        }
        
        // Cerca tipo di arrampicata
        if (stripos($conversationHistory, 'boulder') !== false) {
            $preferences['type'] = 'boulder';
        } elseif (stripos($conversationHistory, 'sportiva') !== false) {
            $preferences['type'] = 'sportiva';
        } elseif (stripos($conversationHistory, 'trad') !== false) {
            $preferences['type'] = 'tradizionale';
        }
        
        return $preferences;
    }

    /**
     * Trova prodotti raccomandati basati su preferenze
     */
    /**
 * Trova prodotti raccomandati basati su preferenze
 */
    /**
 * Trova prodotti raccomandati basati su preferenze
 */
    private function getRecommendedProducts($products, $userMessage, $preferences)
    {
        $recommended = collect([]);
        
        // Filtra per budget se specificato
        $filtered = $products;
        if (isset($preferences['budget'])) {
            $filtered = $filtered->filter(function($product) use ($preferences) {
                return $product->price <= $preferences['budget'];
            });
        }
        
        $userMessageLower = strtolower($userMessage);
        
        // SCARPETTE
        if (stripos($userMessageLower, 'scarpett') !== false || 
            stripos($userMessageLower, 'scarpe') !== false ||
            stripos($userMessageLower, 'climbing shoe') !== false) {
            
            $recommended = $filtered->filter(function($product) {
                $nameLower = strtolower($product->name);
                return stripos($nameLower, 'sportiva') !== false || 
                    stripos($nameLower, 'scarpa') !== false ||
                    stripos($nameLower, 'five ten') !== false ||
                    stripos($nameLower, 'evolv') !== false ||
                    stripos($nameLower, 'tenaya') !== false ||
                    stripos($nameLower, 'anasazi') !== false ||
                    stripos($nameLower, 'solution') !== false ||
                    stripos($nameLower, 'instinct') !== false ||
                    stripos($nameLower, 'shaman') !== false ||
                    stripos($nameLower, 'oasi') !== false;
            })->take(3);
        }
        // IMBRACATURE
        elseif (stripos($userMessageLower, 'imbracatur') !== false || 
                stripos($userMessageLower, 'harness') !== false ||
                stripos($userMessageLower, 'imbrago') !== false) {
            
            $recommended = $filtered->filter(function($product) {
                $nameLower = strtolower($product->name);
                return stripos($nameLower, 'momentum') !== false || 
                    stripos($nameLower, 'corax') !== false ||
                    stripos($nameLower, 'ar-395') !== false ||
                    stripos($nameLower, 'jay') !== false ||
                    stripos($nameLower, 'energy') !== false;
            })->take(3);
        }
        // MOSCHETTONI
        elseif (stripos($userMessageLower, 'moschett') !== false || 
                stripos($userMessageLower, 'carabiner') !== false) {
            
            $recommended = $filtered->filter(function($product) {
                $nameLower = strtolower($product->name);
                return stripos($nameLower, 'spirit') !== false || 
                    stripos($nameLower, 'rocklock') !== false ||
                    stripos($nameLower, 'shadow') !== false ||
                    stripos($nameLower, 'photon') !== false;
            })->take(3);
        }
        // ASSICURATORI
        elseif (stripos($userMessageLower, 'assicurator') !== false || 
                stripos($userMessageLower, 'grigri') !== false ||
                stripos($userMessageLower, 'atc') !== false ||
                stripos($userMessageLower, 'belay') !== false) {
            
            $recommended = $filtered->filter(function($product) {
                $nameLower = strtolower($product->name);
                return stripos($nameLower, 'grigri') !== false || 
                    stripos($nameLower, 'atc') !== false ||
                    stripos($nameLower, 'mega jul') !== false ||
                    stripos($nameLower, 'smart') !== false;
            })->take(3);
        }
        // CORDE
        elseif (stripos($userMessageLower, 'corda') !== false || 
                stripos($userMessageLower, 'corde') !== false ||
                stripos($userMessageLower, 'rope') !== false) {
            
            $recommended = $filtered->filter(function($product) {
                $nameLower = strtolower($product->name);
                $descLower = strtolower($product->description);
                return stripos($nameLower, 'beal') !== false || 
                    stripos($nameLower, 'mammut') !== false ||
                    stripos($nameLower, 'edelrid') !== false ||
                    stripos($descLower, 'corda') !== false;
            })->take(3);
        }
        // MAGNESITE
        elseif (stripos($userMessageLower, 'magnesite') !== false || 
                stripos($userMessageLower, 'chalk') !== false ||
                stripos($userMessageLower, 'polvere') !== false) {
            
            $recommended = $filtered->filter(function($product) {
                $nameLower = strtolower($product->name);
                return stripos($nameLower, 'sakab') !== false || 
                    stripos($nameLower, 'white gold') !== false ||
                    stripos($nameLower, 'secret stuff') !== false;
            })->take(3);
        }
        // CASCO
        elseif (stripos($userMessageLower, 'casco') !== false || 
                stripos($userMessageLower, 'helmet') !== false) {
            
            $recommended = $filtered->filter(function($product) {
                $nameLower = strtolower($product->name);
                return stripos($nameLower, 'meteor') !== false || 
                    stripos($nameLower, 'half dome') !== false ||
                    stripos($nameLower, 'wall rider') !== false;
            })->take(3);
        }
        // CRASH PAD
        elseif (stripos($userMessageLower, 'crash pad') !== false || 
                stripos($userMessageLower, 'materasso') !== false ||
                stripos($userMessageLower, 'boulder pad') !== false) {
            
            $recommended = $filtered->filter(function($product) {
                $nameLower = strtolower($product->name);
                return stripos($nameLower, 'mondo') !== false || 
                    stripos($nameLower, 'session') !== false;
            })->take(3);
        }
        // RINVII
        elseif (stripos($userMessageLower, 'rinvii') !== false || 
                stripos($userMessageLower, 'rinvio') !== false ||
                stripos($userMessageLower, 'quickdraw') !== false) {
            
            $recommended = $filtered->filter(function($product) {
                $nameLower = strtolower($product->name);
                return stripos($nameLower, 'express') !== false || 
                    stripos($nameLower, 'nitron') !== false;
            })->take(3);
        }
        
        // Se non trova nulla di specifico, suggerisce prodotti più economici
        if ($recommended->isEmpty()) {
            $recommended = $filtered->sortBy('price')->take(3);
        }
        
        return $recommended;
    }

    /**
     * Costruisce prompt avanzato per l'AI
     */
    /**
 * Costruisce prompt avanzato per l'AI
 */
private function buildAdvancedPrompt($productsList, $conversationHistory, $userMessage, $preferences, $recommendedProducts)
{
    $preferencesText = '';
    if (!empty($preferences)) {
        $preferencesText = "\n\n🎯 PREFERENZE CLIENTE:";
        if (isset($preferences['level'])) {
            $preferencesText .= "\n- Livello: {$preferences['level']}";
        }
        if (isset($preferences['budget'])) {
            $preferencesText .= "\n- Budget: €{$preferences['budget']}";
        }
        if (isset($preferences['type'])) {
            $preferencesText .= "\n- Tipo arrampicata: {$preferences['type']}";
        }
    }

    // Determina se è una richiesta di acquisto o una domanda generica
    $isProductRequest = $this->isProductRequest($userMessage);
    
    if ($isProductRequest && $recommendedProducts->isNotEmpty()) {
        // MODALITÀ VENDITORE - Consiglia prodotti specifici
        $list = '';
        foreach ($recommendedProducts as $product) {
            $list .= "\n[ID:{$product->id}] {$product->name} - €{$product->price} - {$product->description}";
        }
        
        return "Sei un esperto venditore di Climbing Store specializzato in arrampicata.

STORICO CONVERSAZIONE:
{$conversationHistory}
{$preferencesText}

Il cliente chiede: \"{$userMessage}\"

PRODOTTI PERFETTI PER QUESTA RICHIESTA:{$list}

ISTRUZIONI:
1. Consiglia questi prodotti usando il formato [ID:numero] Nome - €Prezzo
2. Spiega brevemente perché sono adatti
3. Massimo 100 parole
4. Rispondi in italiano

Esempio: \"Per il boulder ti consiglio [ID:6] La Sportiva Solution - €189, scarpetta aggressiva perfetta per strapiombi.\"";
    } else {
        // MODALITÀ COACH - Rispondi a domande tecniche/generiche
        return "Sei un esperto coach di arrampicata con 15 anni di esperienza. Sei appassionato, competente e ami condividere la tua conoscenza.

STORICO CONVERSAZIONE:
{$conversationHistory}
{$preferencesText}

Il cliente chiede: \"{$userMessage}\"

COMPETENZE:
- Tecniche di arrampicata (boulder, lead, trad, alpinismo)
- Allenamento e preparazione fisica
- Sicurezza e prevenzione infortuni
- Consigli su gradi e progressione
- Psicologia dell'arrampicata
- Nutrizione per climber
- Tattiche per risolvere passaggi difficili

ISTRUZIONI:
1. Rispondi in modo chiaro e professionale
2. Usa esempi concreti quando utile
3. Se pertinente, menziona prodotti del catalogo con [ID:X]
4. Massimo 150 parole
5. Rispondi in italiano
6. Sii motivante ed entusiasta!

CATALOGO DISPONIBILE (da menzionare solo se rilevante):
{$productsList}

Rispondi alla domanda del cliente.";
    }
}

/**
 * Determina se il messaggio richiede prodotti o è una domanda generica
 */
private function isProductRequest($message)
{
    $messageLower = strtolower($message);
    
    // Parole chiave ACQUISTO
    $buyKeywords = [
        'cerco', 'cerca', 'comprare', 'acquistare', 'serve', 'bisogno', 
        'consiglia', 'consiglio', 'migliore', 'budget', 'prezzo', 'costa',
        'quale', 'che tipo', 'vorrei', 'voglio', 'ho bisogno', 'mi serve',
        'scarpette', 'imbracatura', 'moschettoni', 'corda', 'casco',
        'assicuratore', 'grigri', 'crash pad', 'magnesite', 'rinvii',
        'kit', 'set', 'attrezzatura', 'equipaggiamento'
    ];
    
    // Parole chiave COACH (domande tecniche)
    $coachKeywords = [
        'come', 'perché', 'quando', 'differenza', 'migliorare', 
        'allenamento', 'tecnica', 'esercizi', 'consiglio', 'suggerimento',
        'imparare', 'iniziare', 'progressione', 'grado', 'difficoltà'
    ];
    
    // Conta keyword di acquisto
    $buyCount = 0;
    foreach ($buyKeywords as $keyword) {
        if (stripos($messageLower, $keyword) !== false) {
            $buyCount++;
        }
    }
    
    // Se ha almeno 1 keyword di acquisto, è una richiesta prodotto
    if ($buyCount > 0) {
        return true;
    }
    
    return false;
}
    private function extractProductIds($aiResponse)
    {
        preg_match_all('/\[ID:(\d+)\]/', $aiResponse, $matches);
        return !empty($matches[1]) ? array_unique($matches[1]) : [];
    }

    public function index()
    {
        return view('ai.chat');
    }

    /**
     * Pulisce la conversazione
     */
    public function clearConversation(Request $request)
    {
        $sessionId = session()->getId();
        AIConversation::where('session_id', $sessionId)->delete();
        
        return response()->json(['success' => true]);
    }
}