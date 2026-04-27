<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Noir Server | To Do List</title>

    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        body {
            background: linear-gradient(135deg, #e0eafc 0%, #cfdef3 100%);
            background-attachment: fixed;
            min-height: 100vh;
        }
        ::-webkit-scrollbar {
            width: 6px;
        }
        ::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.5);
            border-radius: 10px;
        }
        .custom-scrollbar::-webkit-scrollbar {
            width: 4px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: rgba(0, 0, 0, 0.1);
            border-radius: 10px;
        }
    </style>
</head>
<body class="p-4 md:p-8 text-gray-800 antialiased font-sans">

    <div class="max-w-[1440px] mx-auto grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        <div class="lg:col-span-8 space-y-8">
            
            <div class="bg-white/40 backdrop-blur-xl border border-white/50 shadow-2xl rounded-[2rem] p-8 text-center transition-all hover:bg-white/50">
                <img src="{{ asset('noir-server-tdl.png') }}" alt="" class="w-64 h-auto object-contain mx-auto">
                <p class="text-gray-500 mt-2 font-medium">Noir Server To Do List</p>
            </div>

            <div class="bg-white/40 backdrop-blur-xl border border-white/50 shadow-xl rounded-[2rem] p-6">
                <form action="{{ route('tasks.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-12 gap-4">
                    @csrf
                    <div class="md:col-span-5">
                        <input type="text" name="title" placeholder="What needs to be done?" required 
                            class="w-full bg-white/60 border border-white/40 rounded-2xl px-5 py-3 focus:outline-none focus:ring-2 focus:ring-blue-400/50 transition-all placeholder-gray-400 shadow-sm">
                    </div>
                    <div class="md:col-span-3">
                        <input type="date" name="due_date" required 
                            class="w-full bg-white/60 border border-white/40 rounded-2xl px-5 py-3 focus:outline-none focus:ring-2 focus:ring-blue-400/50 transition-all text-gray-600 shadow-sm">
                    </div>
                    <div class="md:col-span-2">
                        <select name="status" class="w-full bg-white/60 border border-white/40 rounded-2xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-400/50 transition-all text-gray-600 shadow-sm cursor-pointer">
                            <option value="incomplete">Incomplete</option>
                            <option value="ongoing">Ongoing</option>
                            <option value="completed">Completed</option>
                        </select>
                    </div>
                    <div class="md:col-span-2">
                        <button type="submit" class="w-full bg-blue-500/80 hover:bg-blue-600 text-white font-bold rounded-2xl py-3 transition-all shadow-lg active:scale-95">
                            Add Task
                        </button>
                    </div>
                </form>
            </div>

            <div class="grid md:grid-cols-2 gap-8 items-start">
                <div class="bg-white/30 backdrop-blur-2xl border border-white/40 shadow-2xl rounded-[2.5rem] p-7">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-bold text-gray-700">Today</h2>
                        <span class="bg-blue-500/20 text-blue-700 px-3 py-1 rounded-full text-xs font-bold">{{ $todayTasks->count() }} Tasks</span>
                    </div>
                    <div class="space-y-4">
                        @forelse($todayTasks as $task)
                            <div class="group bg-white/50 backdrop-blur-md border border-white/30 rounded-3xl p-5 flex justify-between items-center transition-all hover:translate-y-[-2px] hover:shadow-lg hover:bg-white/70">
                                <div class="flex-1">
                                    <h3 class="font-bold text-lg text-gray-800">{{ $task->title }}</h3>
                                    <p class="text-xs text-gray-400 mt-1 uppercase tracking-widest font-semibold">{{ $task->status }}</p>
                                </div>
                                <div class="flex items-center gap-3">
                                    <form action="{{ route('tasks.update', $task) }}" method="POST">
                                        @csrf @method('PUT')
                                        <select name="status" onchange="this.form.submit()" class="text-[10px] font-black uppercase px-3 py-1.5 rounded-full border border-white/50 cursor-pointer focus:outline-none shadow-sm
                                            @if($task->status == 'ongoing') bg-yellow-400/30 text-yellow-800
                                            @else bg-rose-400/30 text-rose-800 @endif">
                                            <option value="incomplete" @if($task->status == 'incomplete') selected @endif>Incomplete</option>
                                            <option value="ongoing" @if($task->status == 'ongoing') selected @endif>Ongoing</option>
                                            <option value="completed" @if($task->status == 'completed') selected @endif>Finish</option>
                                        </select>
                                    </form>
                                    <form action="{{ route('tasks.destroy', $task) }}" method="POST">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-gray-300 hover:text-rose-500 transition-colors p-1 text-xl">✕</button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <p class="text-center text-gray-400 py-10 italic">No tasks for today. Chill time? ☕</p>
                        @endforelse
                    </div>
                </div>

                <div class="bg-white/30 backdrop-blur-2xl border border-white/40 shadow-2xl rounded-[2.5rem] p-7">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-bold text-gray-700">Tomorrow</h2>
                        <span class="bg-indigo-500/20 text-indigo-700 px-3 py-1 rounded-full text-xs font-bold">{{ $tomorrowTasks->count() }} Tasks</span>
                    </div>
                    <div class="space-y-4">
                        @forelse($tomorrowTasks as $task)
                            <div class="group bg-white/50 backdrop-blur-md border border-white/30 rounded-3xl p-5 flex justify-between items-center transition-all hover:translate-y-[-2px] hover:shadow-lg hover:bg-white/70">
                                <div class="flex-1">
                                    <h3 class="font-bold text-lg text-gray-800">{{ $task->title }}</h3>
                                    <p class="text-xs text-gray-400 mt-1 uppercase tracking-widest font-semibold">{{ $task->status }}</p>
                                </div>
                                <div class="flex items-center gap-3">
                                    <form action="{{ route('tasks.update', $task) }}" method="POST">
                                        @csrf @method('PUT')
                                        <select name="status" onchange="this.form.submit()" class="text-[10px] font-black uppercase px-3 py-1.5 rounded-full border border-white/50 cursor-pointer focus:outline-none shadow-sm
                                            @if($task->status == 'ongoing') bg-yellow-400/30 text-yellow-800
                                            @else bg-rose-400/30 text-rose-800 @endif">
                                            <option value="incomplete" @if($task->status == 'incomplete') selected @endif>Incomplete</option>
                                            <option value="ongoing" @if($task->status == 'ongoing') selected @endif>Ongoing</option>
                                            <option value="completed" @if($task->status == 'completed') selected @endif>Finish</option>
                                        </select>
                                    </form>
                                    <form action="{{ route('tasks.destroy', $task) }}" method="POST">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-gray-300 hover:text-rose-500 transition-colors p-1 text-xl">✕</button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <p class="text-center text-gray-400 py-10 italic">Tomorrow is a blank canvas. 🎨</p>
                        @endforelse
                    </div>
                </div>

                <div class="mt-8">
                    <h2 class="text-2xl font-bold text-gray-700 mb-4 flex items-center gap-3">
                        <span>📅</span> Upcoming Tasks
                    </h2>
                    @if($upcomingTasks->isEmpty())
                        <p class="text-gray-400 italic text-sm">No long-term plans. Just taking it easy for now! 🌴</p>
                    @else
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            @foreach($upcomingTasks as $task)
                                <div class="bg-white/40 backdrop-blur-md border border-white/30 rounded-3xl p-5 flex flex-col gap-4 transition-all hover:bg-white/60">
                                    
                                    <div>
                                        <h3 class="font-bold text-gray-800 leading-snug">{{ $task->title }}</h3>
                                        <p class="text-[10px] text-blue-600 font-black mt-2 uppercase tracking-widest">
                                            Due: {{ \Carbon\Carbon::parse($task->due_date)->format('d M Y') }}
                                        </p>
                                    </div>
                                    
                                    <div class="flex justify-end">
                                        <form action="{{ route('tasks.update', $task) }}" method="POST">
                                            @csrf @method('PUT')
                                            <select name="status" onchange="this.form.submit()" class="text-[10px] font-black uppercase px-3 py-1.5 rounded-full border border-white/50 bg-white/50 cursor-pointer focus:outline-none">
                                                <option value="incomplete">Incomplete</option>
                                                <option value="ongoing">Ongoing</option>
                                                <option value="completed">Completed</option>
                                            </select>
                                        </form>
                                    </div>
                                    
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <div class="bg-white/20 backdrop-blur-lg border border-white/30 shadow-2xl rounded-[2.5rem] p-8">
                <h2 class="text-2xl font-black text-gray-600 mb-6 flex items-center gap-3">
                    <span class="bg-green-500 text-white p-1.5 rounded-xl text-sm">✓</span> Completed History
                </h2>
                @if($completedTasks->isEmpty())
                    <p class="text-center text-gray-400 py-4 italic">Finish a task to see it here!</p>
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach($completedTasks as $task)
    <div class="bg-white/40 backdrop-blur-sm border border-white/20 rounded-2xl p-4 flex justify-between items-center opacity-75 hover:opacity-100 transition-all">
        <div class="flex-1">
            <h3 class="font-bold @if($task->status == 'completed') text-gray-400 line-through decoration-gray-400/50 @else text-rose-400/80 @endif">
                {{ $task->title }}
            </h3>
            
            <p class="text-[10px] font-bold mt-1">
               @if($task->status == 'completed')
    <span class="text-green-500">
        ✓ Finished: {{ $task->updated_at->format('d M Y h:i A') }}
    </span>
@else
    <span class="text-rose-500">
        ✕ Incomplete: {{ $task->updated_at->format('d M Y h:i A') }}
    </span>
@endif
            </p>
        </div>
        
        <div class="flex items-center gap-2">
            <form action="{{ route('tasks.update', $task) }}" method="POST">
                @csrf @method('PUT')
                <input type="hidden" name="status" value="ongoing">
                <button type="submit" title="Restore to Ongoing" class="text-blue-400 hover:text-blue-600 text-lg">↺</button>
            </form>
            
            <form action="{{ route('tasks.destroy', $task) }}" method="POST">
                @csrf @method('DELETE')
                <button type="submit" class="text-rose-300 hover:text-rose-500 font-bold">✕</button>
            </form>
        </div>
    </div>
@endforeach
                    </div>
                @endif
            </div>
        </div>

        <div class="lg:col-span-4">
            <div class="bg-white/30 backdrop-blur-2xl border border-white/40 shadow-2xl rounded-[2.5rem] p-7 sticky top-8">
                <h2 class="text-2xl font-bold text-gray-700 mb-6 flex items-center gap-3">
                    <span>📝</span> Quick Notes
                </h2>
                
                <form action="{{ route('notes.store') }}" method="POST" class="mb-6">
                    @csrf
                    <textarea name="content" rows="4" placeholder="Type a quick idea..." required 
                        class="w-full bg-white/60 border border-white/40 rounded-2xl px-5 py-4 focus:outline-none focus:ring-2 focus:ring-blue-400/50 transition-all placeholder-gray-400 shadow-sm text-sm resize-none"></textarea>
                    <button type="submit" class="w-full mt-3 bg-gray-800/90 hover:bg-black text-white font-bold rounded-xl py-3 text-xs tracking-widest uppercase transition-all shadow-lg active:scale-95">
                        Save Note
                    </button>
                </form>

                <div class="space-y-4 max-h-[50vh] overflow-y-auto pr-2 custom-scrollbar">
                    @forelse($notes as $note)
                        <div class="backdrop-blur-md border rounded-2xl p-5 transition-all hover:bg-white/70 group
                            {{ $note->is_pinned ? 'bg-blue-50/50 border-blue-300/50 shadow-md' : 'bg-white/50 border-white/30' }}">
                            
                            <p class="text-sm text-gray-700 leading-relaxed">{{ $note->content }}</p>
                            
                            <div class="mt-4 flex justify-between items-center border-t border-gray-200/50 pt-3">
                                <div class="flex items-center gap-3">
                                    <form action="{{ route('notes.pin', $note) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="transition-all hover:scale-110 {{ $note->is_pinned ? 'text-blue-500' : 'text-gray-300 hover:text-blue-400' }}" title="Toggle Pin">
                                            📌
                                        </button>
                                    </form>
                                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-tighter">{{ $note->created_at->diffForHumans() }}</span>
                                </div>

                                <form action="{{ route('notes.destroy', $note) }}" method="POST">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-rose-300 hover:text-rose-500 opacity-0 group-hover:opacity-100 transition-all">
                                        <span class="text-xs font-bold">Delete</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <p class="text-center text-gray-400 py-10 italic text-sm">No notes yet. Jot something down!</p>
                    @endforelse
                </div>
            </div>
        </div>

    </div>

    <script>
        document.querySelectorAll('form select').forEach(select => {
            select.addEventListener('change', function() {
                this.closest('div.group').style.opacity = '0.5';
            });
        });
    </script>
</body>
</html>