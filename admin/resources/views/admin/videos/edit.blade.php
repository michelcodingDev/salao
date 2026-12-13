<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Vídeo - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">
    <div class="container mx-auto py-8 px-4">
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Editar Vídeo</h1>
                <p class="text-gray-600">Edite as informações do vídeo</p>
            </div>
            <a href="{{ route('admin.videos.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                <svg class="w-5 h-5 mr-2 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7m0 0l7-7m7 7v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                Voltar
            </a>
        </div>

        <div class="bg-white rounded-xl shadow overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-xl font-bold text-gray-800">Editar: {{ $video->title }}</h2>
            </div>
            
            <form action="{{ route('admin.videos.update', $video->id) }}" method="POST" class="p-6">
                @csrf
                @method('PUT')
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Título</label>
                        <input type="text" name="title" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500" value="{{ old('title', $video->title) }}" required>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Subtítulo</label>
                        <input type="text" name="subtitle" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500" value="{{ old('subtitle', $video->subtitle) }}">
                    </div>
                    
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">URL do Vídeo</label>
                        <input type="url" name="src" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500" value="{{ old('src', $video->src) }}" required>
                        <p class="text-xs text-gray-500 mt-1">Use o link de incorporação (embed) do YouTube ou Vimeo</p>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tipo</label>
                        <select name="type" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500">
                            <option value="youtube" {{ old('type', $video->type) === 'youtube' ? 'selected' : '' }}>YouTube</option>
                            <option value="vimeo" {{ old('type', $video->type) === 'vimeo' ? 'selected' : '' }}>Vimeo</option>
                            <option value="self" {{ old('type', $video->type) === 'self' ? 'selected' : '' }}>Próprio</option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Ordem de Exibição</label>
                        <input type="number" name="sort_order" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500" value="{{ old('sort_order', $video->sort_order) }}">
                    </div>
                    
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Imagem de Capa (opcional)</label>
                        <input type="text" name="cover" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500" value="{{ old('cover', $video->cover) }}" placeholder="/images/videos/video.jpg">
                    </div>
                    
                    <div>
                        <div class="flex items-center">
                            <input type="checkbox" name="is_active" value="1" class="w-4 h-4 text-yellow-500 border-gray-300 rounded focus:ring-yellow-500" {{ old('is_active', $video->is_active) ? 'checked' : '' }}>
                            <label class="ml-2 text-sm text-gray-700">Vídeo ativo</label>
                        </div>
                    </div>
                </div>
                
                <div class="mt-6 flex justify-end space-x-3">
                    <a href="{{ route('admin.videos.index') }}" class="px-4 py-2 text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300 transition-colors">Cancelar</a>
                    <button type="submit" class="px-6 py-2 bg-yellow-500 text-white rounded-lg font-medium hover:bg-yellow-600 transition-colors">Salvar Alterações</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>