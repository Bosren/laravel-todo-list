<x-app-layout>
<div class="min-h-screen bg-gradient-to-br from-slate-50 to-gray-100"
     x-data="{ modal: false }">

    <!-- Header Profil -->
    <div class="bg-white shadow-sm border-b">
        <div class="max-w-7xl mx-auto px-6 py-8">

            <!-- Mobile: 1 kolom / Desktop: 3 kolom -->
            <div class="flex flex-col md:flex-row md:items-center gap-8">

                <!-- Foto Profil -->
                <div class="relative group mx-auto md:mx-0">
                    <img src="{{ auth()->user()->avatar_url }}" 
                         class="w-28 h-28 md:w-32 md:h-32 rounded-full border-4 border-white shadow-xl object-cover ring-4 ring-purple-100">

                    <label class="absolute inset-0 flex items-center justify-center bg-black/60 rounded-full opacity-0 group-hover:opacity-100 transition cursor-pointer">
                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>

                        <form action="{{ route('profile.upload') }}" method="POST" enctype="multipart/form-data" class="hidden">
                            @csrf
                            <input type="file" name="avatar" accept="image/*" onchange="this.closest('form').submit()" class="hidden">
                        </form>
                    </label>
                </div>

                <!-- Nama User -->
                <div class="text-center md:text-left">
                    <h1 class="text-3xl md:text-4xl font-bold text-gray-800">Halo, {{ auth()->user()->name }}</h1>
                    <p class="text-gray-600 mt-2 text-lg">Semangat nugas hari ini!, Capek? Istirahat dulu aja</p>
                </div>

                <!-- Total tugas -->
                <div class="md:ml-auto text-center md:text-right">
                    <p class="text-sm text-gray-500">Total Tugas</p>
                    <p class="text-4xl md:text-5xl font-bold text-purple-600">
                        {{ auth()->user()->tasks()->count() }}
                    </p>
                </div>

            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-6 py-12">

        <!-- Stats -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-5 md:gap-8 mb-16">

            <div class="bg-white rounded-2xl shadow-xl p-6 border text-center md:text-left">
                <p class="text-gray-600">Pending</p>
                <p class="text-3xl md:text-5xl font-bold text-orange-600 mt-2">
                    {{ auth()->user()->tasks()->where('status','pending')->count() }}
                </p>
            </div>

            <div class="bg-white rounded-2xl shadow-xl p-6 border text-center md:text-left">
                <p class="text-gray-600">Completed</p>
                <p class="text-3xl md:text-5xl font-bold text-green-600 mt-2">
                    {{ auth()->user()->tasks()->where('status','completed')->count() }}
                </p>
            </div>

            <div class="bg-white rounded-2xl shadow-xl p-6 border text-center md:text-left col-span-2 md:col-span-1">
                <p class="text-gray-600">High Priority</p>
                <p class="text-3xl md:text-5xl font-bold text-red-600 mt-2">
                    {{ auth()->user()->tasks()->where('priority','high')->where('status','!=','completed')->count() }}
                </p>
            </div>

            <!-- Desktop: Tombol Create Task --><!---->
            <div class="hidden md:block bg-gradient-to-r from-purple-600 to-pink-600 rounded-3xl p-10 text-white shadow-2xl">
                <p class="text-xl font-bold mb-6">Buat Tugas Baru</p>
                <button @click="modal = 'create'"
                        class="w-full bg-white text-purple-700 font-bold py-6 rounded-2xl hover:bg-gray-50 transition text-xl">
                    + Tambah Tugas
                </button>
            </div>

        </div>

        <!-- Daftar Tugas -->
        <div class="bg-white rounded-3xl shadow-2xl border p-6 md:p-10">
            <h2 class="text-2xl md:text-3xl font-bold mb-10 text-gray-800">Daftar Tugas Saya</h2>

            @if(auth()->user()->tasks()->count() == 0)
                <div class="text-center py-20">
                    <p class="text-gray-400 text-2xl">Belum ada tugas. Yuk buat yang pertama!</p>
                </div>
            @else
                <div class="space-y-6">

                    @foreach(auth()->user()->tasks()->latest()->get() as $task)

                        <div class="bg-gray-50 rounded-2xl p-6 md:p-8 shadow border-l-8
                            {{ $task->priority == 'high' ? 'border-red-500' : ($task->priority == 'medium' ? 'border-yellow-500' : 'border-green-500') }}
                            {{ $task->status == 'completed' ? 'opacity-60' : '' }}">

                            <div class="flex flex-col md:flex-row md:items-start justify-between gap-6">

                                <div class="flex items-start gap-4 flex-1">

                                    <!-- Checklist -->
                                    <form action="{{ route('tasks.toggle', $task) }}" method="POST">
                                        @csrf
                                        <button class="mt-1">
                                            <div class="w-7 h-7 md:w-9 md:h-9 rounded-full border-4 flex items-center justify-center
                                                {{ $task->status == 'completed' ? 'bg-green-500 border-green-500' : 'border-gray-400 hover:border-purple-600' }}">
                                                @if($task->status == 'completed')
                                                    <svg class="w-4 h-4 md:w-6 md:h-6 text-white" fill="currentColor">
                                                        <path fill-rule="evenodd" d="M16.707 5.293l-8 8-4-4" />
                                                    </svg>
                                                @endif
                                            </div>
                                        </button>
                                    </form>

                                    <!-- Detail -->
                                    <div>
                                        <h3 class="text-xl md:text-2xl font-bold
                                            {{ $task->status == 'completed' ? 'line-through text-gray-500' : 'text-gray-800' }}">
                                            {{ $task->title }}
                                        </h3>

                                        <p class="text-gray-700 mt-2 text-base md:text-lg">{{ $task->description }}</p>

                                        <div class="flex flex-wrap items-center gap-3 mt-4 text-sm md:text-lg">
                                            <span class="bg-gray-200 px-4 py-2 rounded-full">
                                                {{ $task->due_date->format('d M Y - H:i') }}
                                            </span>

                                            <span class="px-4 py-2 rounded-full font-bold
                                                {{ $task->priority == 'high' ? 'bg-red-100 text-red-800' : ($task->priority == 'medium' ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800') }}">
                                                {{ strtoupper($task->priority) }}
                                            </span>

                                            <span class="px-4 py-2 rounded-full
                                                {{ $task->status == 'completed' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                                {{ $task->status == 'completed' ? 'SELESAI' : 'PENDING' }}
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Tombol Edit & Hapus -->
                                <div class="flex gap-4 self-end md:self-auto">
                                    <button @click="modal = 'edit-{{ $task->id }}'"
                                        class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 md:px-6 md:py-3 rounded-xl">
                                        Edit
                                    </button>

                                    <form action="{{ route('tasks.destroy', $task) }}" method="POST"
                                          onsubmit="return confirm('Yakin hapus tugas ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="bg-gradient-to-r from-red-600 to-red-700 text-white px-6 py-3 rounded-xl">
                                            Hapus
                                        </button>
                                    </form>
                                </div>

                            </div>

                        </div>

                    @endforeach

                </div>
            @endif
        </div>

    </div>

    <!-- Floating Button untuk Mobile -->
    <button @click="modal = 'create'"
        class="md:hidden fixed bottom-6 right-6 bg-purple-600 text-white w-16 h-16 rounded-full shadow-2xl text-4xl flex items-center justify-center">
        +
    </button>




    <!-- ========= MODAL CREATE ========= -->
    <div x-show="modal === 'create'" class="fixed inset-0 bg-black/70 z-50 flex items-center justify-center p-4">

        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-lg mx-auto p-6 md:p-8 relative">
            <button @click="modal = false" class="absolute top-6 right-6 text-gray-400 hover:text-gray-700">✕</button>

            <h2 class="text-3xl font-bold text-center mb-8 text-gray-800">Buat Tugas Baru</h2>

            <form action="{{ route('tasks.store') }}" method="POST" class="space-y-6">
                @csrf

                <input type="text" name="title" placeholder="Judul tugas" required class="w-full px-5 py-4 border rounded-xl">

                <textarea name="description" placeholder="Deskripsi (opsional)" rows="4"
                          class="w-full px-5 py-4 border rounded-xl"></textarea>

                <input type="datetime-local" name="due_date" required class="w-full px-5 py-4 border rounded-xl">

                <select name="priority" class="w-full px-5 py-4 border rounded-xl">
                    <option value="low">Low</option>
                    <option value="medium" selected>Medium</option>
                    <option value="high">High</option>
                </select>

                <div class="flex gap-4 pt-4">
                    <button type="button" @click="modal = false"
                        class="flex-1 py-4 border rounded-xl">Batal</button>

                    <button type="submit"
                        class="flex-1 bg-purple-600 text-white py-4 rounded-xl">Simpan</button>
                </div>
            </form>
        </div>
    </div>


    <!-- ========= MODAL EDIT ========= -->
    @foreach(auth()->user()->tasks as $task)
    <div x-show="modal === 'edit-{{ $task->id }}'"
         class="fixed inset-0 bg-black/70 z-50 flex items-center justify-center p-4">

        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-lg mx-auto p-6 md:p-8 relative">
            <button @click="modal = false" class="absolute top-6 right-6 text-gray-400 hover:text-gray-700">✕</button>

            <h2 class="text-3xl font-bold text-center mb-8 text-gray-800">Edit Tugas</h2>

            <form action="{{ route('tasks.update', $task->id) }}" method="POST">
                @csrf
                @method('PUT')

                <label class="block">Title</label>
                <input type="text" name="title" class="w-full px-4 py-2 border rounded-lg"
                       value="{{ $task->title }}">

                <label class="block mt-4">Description</label>
                <textarea name="description" class="w-full px-4 py-2 border rounded-lg">{{ $task->description }}</textarea>

                <label class="block mt-4">Due Date</label>
                <input type="datetime-local" name="due_date"
                       class="w-full px-4 py-2 border rounded-lg"
                       value="{{ $task->due_date ? \Carbon\Carbon::parse($task->due_date)->format('Y-m-d\TH:i') : '' }}">

                <label class="block mt-4">Priority</label>
                <select name="priority" class="w-full px-4 py-2 border rounded-lg">
                    <option value="low"     {{ $task->priority == 'low' ? 'selected' : '' }}>Low</option>
                    <option value="medium"  {{ $task->priority == 'medium' ? 'selected' : '' }}>Medium</option>
                    <option value="high"    {{ $task->priority == 'high' ? 'selected' : '' }}>High</option>
                </select>

                <label class="block mt-4">Status</label>
                <select name="status" class="w-full px-4 py-2 border rounded-lg">
                    <option value="pending"   {{ $task->status == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="completed" {{ $task->status == 'completed' ? 'selected' : '' }}>Completed</option>
                </select>

                <button type="submit"
                        class="mt-6 w-full bg-blue-600 text-white py-2 rounded-lg">
                    Update Task
                </button>
            </form>

        </div>
    </div>
    @endforeach

</div>

<script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
</x-app-layout>
