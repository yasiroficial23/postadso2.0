{{-- resources/views/admin/posts/edit.blade.php --}}
<x-layouts.app :title="__('Editar Post')">
    <div class="min-h-screen bg-gradient-to-br from-slate-50 to-slate-100 dark:from-zinc-900 dark:to-zinc-800 p-4 md:p-8">
        <div class="max-w-4xl mx-auto">

            {{-- Header --}}
            <div class="mb-8">
                <div class="flex items-center gap-4">
                    <a href="{{ route('admin.posts.index') }}" class="text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                        </svg>
                    </a>
                    <div>
                        <h1 class="text-4xl font-bold text-gray-900 dark:text-white">{{ __('Editar Post') }}</h1>
                        <p class="text-gray-600 dark:text-gray-400 mt-1">{{ __('Actualizar información del artículo') }}</p>
                    </div>
                </div>
            </div>

            @if($errors->any())
                <div class="mb-6 p-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-xl">
                    <p class="text-sm font-semibold text-red-700 dark:text-red-400 mb-1">Por favor corrige los siguientes errores:</p>
                    <ul class="list-disc list-inside text-sm text-red-600 dark:text-red-400 space-y-0.5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white dark:bg-zinc-800 rounded-xl shadow-md border border-gray-200 dark:border-zinc-700 p-8">
                <form action="{{ route('admin.posts.update', $post) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')

                    {{-- ID (solo lectura) --}}
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 p-4 bg-gray-50 dark:bg-zinc-900/50 rounded-lg border border-gray-200 dark:border-zinc-700 text-sm">
                        <div>
                            <p class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide mb-1">ID</p>
                            <p class="font-bold text-gray-900 dark:text-white">{{ $post->id }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide mb-1">User ID</p>
                            <p class="font-bold text-gray-900 dark:text-white">{{ $post->user_id }} <span class="font-normal text-gray-500">({{ $post->user->name ?? '-' }})</span></p>
                        </div>
                        <div>
                            <p class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide mb-1">Creado</p>
                            <p class="font-bold text-gray-900 dark:text-white">{{ $post->created_at?->format('d/m/Y H:i') }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide mb-1">Actualizado</p>
                            <p class="font-bold text-gray-900 dark:text-white">{{ $post->updated_at?->format('d/m/Y H:i') }}</p>
                        </div>
                    </div>

                    {{-- Título --}}
                    <div>
                        <label for="title" class="block text-sm font-semibold text-gray-900 dark:text-white mb-2">
                            {{ __('Título') }}
                        </label>
                        <input
                            type="text"
                            id="title"
                            name="title"
                            value="{{ old('title', $post->title) }}"
                            placeholder="{{ __('Escribe el título del post') }}"
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 dark:border-zinc-600 bg-white dark:bg-zinc-700 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition @error('title') border-red-500 @enderror"
                        >
                        @error('title') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                    </div>

                    {{-- Slug --}}
                    <div>
                        <label for="slug" class="block text-sm font-semibold text-gray-900 dark:text-white mb-1">
                            {{ __('Slug') }}
                        </label>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mb-2">Identificador único en la URL. Se auto-genera si lo dejas vacío.</p>
                        <input
                            type="text"
                            id="slug"
                            name="slug"
                            value="{{ old('slug', $post->slug) }}"
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 dark:border-zinc-600 bg-white dark:bg-zinc-700 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition font-mono text-sm @error('slug') border-red-500 @enderror"
                        >
                        @error('slug') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                    </div>

                    {{-- Extracto --}}
                    <div>
                        <label for="excerpt" class="block text-sm font-semibold text-gray-900 dark:text-white mb-2">
                            {{ __('Extracto') }}
                        </label>
                        <textarea
                            id="excerpt"
                            name="excerpt"
                            rows="3"
                            placeholder="{{ __('Resumen breve del artículo') }}"
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 dark:border-zinc-600 bg-white dark:bg-zinc-700 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition @error('excerpt') border-red-500 @enderror"
                        >{{ old('excerpt', $post->excerpt) }}</textarea>
                        @error('excerpt') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                    </div>

                    {{-- Contenido --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-900 dark:text-white mb-2">
                            {{ __('Contenido') }}
                        </label>
                        <div id="editor" style="height: 500px; background: #1f2937; border-radius: 0.5rem; border: 1px solid #52525b;"></div>
                        <input type="hidden" name="content" id="content" value="">
                        @error('content') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                    </div>

                    {{-- image_path --}}
                    <div>
                        <label for="image_path" class="block text-sm font-semibold text-gray-900 dark:text-white mb-2">
                            {{ __('URL de Imagen') }} <span class="text-xs font-normal text-gray-500">(image_path)</span>
                        </label>
                        @if($post->image_path)
                            <div class="mb-3 flex items-center gap-3 p-3 bg-gray-50 dark:bg-zinc-900/50 rounded-lg border border-gray-200 dark:border-zinc-700">
                                <img
                                    src="{{ Str::startsWith($post->image_path, ['http://','https://']) ? $post->image_path : asset($post->image_path) }}"
                                    alt="{{ $post->title }}"
                                    class="w-16 h-16 rounded-lg object-cover border border-gray-200 dark:border-zinc-600 flex-shrink-0"
                                >
                                <div class="min-w-0">
                                    <p class="text-xs font-medium text-gray-500 dark:text-gray-400 mb-0.5">Imagen actual</p>
                                    <p class="text-xs text-gray-600 dark:text-gray-300 font-mono break-all">{{ Str::limit($post->image_path, 60) }}</p>
                                </div>
                            </div>
                        @endif
                        <input
                            type="text"
                            id="image_path"
                            name="image_path"
                            value="{{ old('image_path', $post->image_path) }}"
                            placeholder="https://ejemplo.com/imagen.jpg"
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 dark:border-zinc-600 bg-white dark:bg-zinc-700 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition @error('image_path') border-red-500 @enderror"
                        >
                        @error('image_path') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                    </div>

                    {{-- Categoría + Fecha publicación --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        {{-- category_id --}}
                        <div>
                            <label for="category_id" class="block text-sm font-semibold text-gray-900 dark:text-white mb-2">
                                {{ __('Categoría') }}
                                <span class="text-xs font-normal text-gray-500">(category_id)</span>
                            </label>
                            <select
                                id="category_id"
                                name="category_id"
                                class="w-full px-4 py-2.5 rounded-lg border border-gray-300 dark:border-zinc-600 bg-white dark:bg-zinc-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent transition @error('category_id') border-red-500 @enderror"
                            >
                                <option value="">-- Seleccionar categoría --</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id', $post->category_id) == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }} (ID: {{ $category->id }})
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                        </div>

                        {{-- published_at --}}
                        <div>
                            <label for="published_at" class="block text-sm font-semibold text-gray-900 dark:text-white mb-2">
                                {{ __('Fecha de publicación') }} <span class="text-xs font-normal text-gray-500">(published_at)</span>
                            </label>
                            <input
                                type="datetime-local"
                                id="published_at"
                                name="published_at"
                                value="{{ old('published_at', $post->published_at ? \Carbon\Carbon::parse($post->published_at)->format('Y-m-d\TH:i') : '') }}"
                                class="w-full px-4 py-2.5 rounded-lg border border-gray-300 dark:border-zinc-600 bg-white dark:bg-zinc-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent transition @error('published_at') border-red-500 @enderror"
                            >
                            @error('published_at') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    {{-- is_published --}}
                    <div>
                        <label for="is_published" class="flex items-center gap-3 cursor-pointer">
                            <input type="hidden" name="is_published" value="0">
                            <input
                                type="checkbox"
                                id="is_published"
                                name="is_published"
                                value="1"
                                {{ old('is_published', $post->is_published) ? 'checked' : '' }}
                                class="w-4 h-4 rounded border-gray-300 text-blue-600 focus:ring-2 focus:ring-blue-500 dark:border-zinc-600 dark:bg-zinc-700 cursor-pointer"
                            >
                            <span class="text-sm font-semibold text-gray-900 dark:text-white">
                                {{ __('Publicado') }}
                                <span class="text-xs font-normal text-gray-500">(is_published)</span>
                            </span>
                        </label>
                    </div>

                    {{-- Acciones --}}
                    <div class="flex gap-4 pt-6 border-t border-gray-200 dark:border-zinc-700">
                        <a
                            href="{{ route('admin.posts.index') }}"
                            class="flex-1 px-6 py-2.5 bg-gray-200 dark:bg-zinc-700 text-gray-900 dark:text-white font-semibold rounded-lg hover:bg-gray-300 dark:hover:bg-zinc-600 transition text-center"
                        >
                            {{ __('Cancelar') }}
                        </a>
                        <button
                            type="submit"
                            class="flex-1 px-6 py-2.5 bg-gradient-to-r from-indigo-600 to-indigo-700 text-white font-semibold rounded-lg hover:shadow-lg transform hover:scale-105 transition-all duration-200 flex items-center justify-center gap-2"
                        >
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            {{ __('Guardar Cambios') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    </div>

    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
    <style>
        #editor {
            background: #1f2937 !important;
            border-radius: 0.5rem;
            color: white;
        }
        .ql-container { border: none !important; }
        .ql-editor { color: white !important; background: #1f2937 !important; }
        .ql-editor.ql-blank::before { color: #9ca3af !important; }
        .ql-toolbar { background: #374151 !important; border: 1px solid #52525b !important; border-radius: 0.5rem 0.5rem 0 0 !important; }
        .ql-toolbar button { color: white !important; border-color: #52525b !important; }
        .ql-toolbar button:hover { background: #4b5563 !important; }
        .ql-toolbar button.ql-active { background: #4b5563 !important; }
        .ql-toolbar.ql-snow .ql-stroke { stroke: white !important; }
        .ql-toolbar.ql-snow .ql-fill { fill: white !important; }
        .ql-toolbar.ql-snow .ql-picker-label { color: white !important; }
        .ql-toolbar .ql-picker-label { color: white !important; }
        .ql-toolbar .ql-formats { margin-right: 15px; }
        .ql-toolbar .ql-picker-options { background: #1f2937 !important; color: white !important; border: 1px solid #52525b !important; }
        .ql-toolbar .ql-picker-options .ql-selected { background: #4b5563 !important; color: white !important; }
        /* Asegurar visibilidad de SVGs */
        .ql-toolbar button svg { stroke: white !important; fill: white !important; }
        .ql-snow svg { stroke: white !important; fill: white !important; }
    </style>
    <script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
    <script>
        let quill = new Quill('#editor', {
            theme: 'snow',
            modules: {
                toolbar: [
                    [{ 'header': [1, 2, 3, false] }],
                    ['bold', 'italic', 'underline', 'strike'],
                    [{ 'color': [] }, { 'background': [] }],
                    [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                    ['link', 'image'],
                    ['clean']
                ]
            }
        });
    <script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
    <script>
        // Inicializar el editor Quill
        const quill = new Quill('#editor', {
            theme: 'snow',
            modules: {
                toolbar: [
                    [{ 'header': [1, 2, 3, false] }],
                    ['bold', 'italic', 'underline', 'strike'],
                    [{ 'color': [] }, { 'background': [] }],
                    [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                    ['link', 'image'],
                    ['clean']
                ]
            }
        });
        
        const contentInput = document.getElementById('content');
        const currentContent = @json($post->content ?? '');
        
        // Cargar el contenido actual del post
        if (currentContent) {
            quill.root.innerHTML = currentContent;
        }
        
        // Sincronizar contenido cada vez que cambios ocurran
        quill.on('text-change', function() {
            contentInput.value = quill.root.innerHTML;
        });
        
        // También sincronizar antes de enviar
        document.querySelector('form').addEventListener('submit', function() {
            contentInput.value = quill.root.innerHTML;
        });
    </script>
    </script>
</x-layouts.app>