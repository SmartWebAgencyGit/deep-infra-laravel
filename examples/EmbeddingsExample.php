<?php

use SmartWebAgency\LaravelDeepInfra\Facades\DeepInfra;

// Generate embeddings for a single text
$response = DeepInfra::embeddings(
    'BAAI/bge-base-en-v1.5',
    'Laravel is a web application framework with expressive, elegant syntax.'
);

$embedding = $response['data'][0]['embedding'];
echo "Embedding dimension: " . count($embedding) . "\n";

// Generate embeddings for multiple texts
$response = DeepInfra::embeddings(
    'BAAI/bge-base-en-v1.5',
    [
        'Laravel is a PHP framework',
        'Vue.js is a JavaScript framework',
        'Python is a programming language',
    ]
);

foreach ($response['data'] as $index => $item) {
    echo "Text {$index}: " . count($item['embedding']) . " dimensions\n";
}

// Use embeddings for semantic search
$documents = [
    'Laravel provides elegant syntax',
    'DeepInfra offers AI models',
    'PHP is a server-side language',
];

// Embed all documents
$docEmbeddings = DeepInfra::embeddings('BAAI/bge-base-en-v1.5', $documents);

// Embed search query
$query = 'What is Laravel?';
$queryEmbedding = DeepInfra::embeddings('BAAI/bge-base-en-v1.5', $query);

// Find most similar document using cosine similarity
// (In production, you'd use a vector database like Milvus, Pinecone, or Qdrant)
