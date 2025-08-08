@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <h2 class="mb-4 text-primary fw-bold">
                    <i class="fas fa-edit me-2"></i> Edit Tugas
                </h2>

                {{-- Tampilkan error validasi --}}
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <strong><i class="fas fa-exclamation-circle"></i> Ada beberapa kesalahan:</strong>
                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>⚠️ {{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('tasks.update', $task->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    {{-- Judul --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            <i class="fas fa-thumbtack me-1 text-secondary"></i> Judul Tugas
                        </label>
                        <input type="text" name="title" class="form-control shadow-sm"
                            value="{{ old('title', $task->title) }}" required>
                    </div>

                    {{-- Deskripsi --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            <i class="fas fa-align-left me-1 text-secondary"></i> Deskripsi
                        </label>
                        <textarea name="description" class="form-control shadow-sm" rows="4" required>{{ old('description', $task->description) }}</textarea>
                    </div>

                    {{-- Tanggal --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            <i class="fas fa-calendar-alt me-1 text-secondary"></i> Tanggal Tenggat
                        </label>
                        <input type="date" name="due_date" class="form-control shadow-sm"
                            value="{{ old('due_date', \Carbon\Carbon::parse($task->due_date)->format('Y-m-d')) }}" required>
                    </div>

                    {{-- Prioritas --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            <i class="fas fa-bullseye me-1 text-secondary"></i> Prioritas
                        </label>
                        <select class="form-select shadow-sm" name="priority" required>
                            @php
                                $priorities = ['High', 'Medium', 'Low'];
                                $selected = old('priority', $task->priority);
                            @endphp
                            @foreach ($priorities as $priority)
                                <option value="{{ $priority }}" {{ $priority == $selected ? 'selected' : '' }}>
                                    {{ $priority }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Checkbox selesai --}}
                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" name="is_completed" id="is_completed" value="1"
                            {{ old('is_completed', $task->is_completed) ? 'checked' : '' }}>
                        <label class="form-check-label fw-semibold text-dark" for="is_completed">
                            <i class="fas fa-check-circle me-1 text-primary"></i> Tandai sebagai selesai
                        </label>
                    </div>

                    {{-- Upload Gambar --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">📷 Ganti Gambar</label>
                        <input type="file" name="gambar" class="form-control shadow-sm" accept="image/*">
                    </div>

                    {{-- Upload File --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">📁 Ganti File</label>
                        <input type="file" name="file" class="form-control shadow-sm"
                            accept=".pdf,.doc,.docx,.xls,.xlsx,.txt,.png,.jpg,.jpeg">
                    </div>

                    {{-- File saat ini --}}
                    @if ($task->file)
                        <div class="mb-3">
                            <p class="fw-semibold mb-1">📎 File Saat Ini:</p>
                            <a href="{{ asset('uploads/' . $task->file) }}" target="_blank">{{ $task->file }}</a>
                        </div>
                    @endif

                    {{-- Gambar saat ini --}}
                    @if ($task->gambar)
                        <div class="mb-3">
                            <p class="fw-semibold mb-1">🖼 Gambar Saat Ini:</p>
                            <img src="{{ asset('uploads/' . $task->gambar) }}" width="150" class="rounded shadow-sm">
                        </div>
                    @endif

                    {{-- Tombol --}}
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('tasks.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-times-circle me-1"></i> Batal
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Tambahan style agar tombol & elemen selaras tema --}}
    <style>
        .btn-primary {
            background-color: #3B38A0;
            border-color: #3B38A0;
        }

        .btn-primary:hover {
            background-color: #1A2A80;
            border-color: #1A2A80;
        }

        .btn-outline-secondary:hover {
            background-color: #7A85C1;
            color: #fff;
            border-color: #7A85C1;
        }

        h2 i {
            color: #3B38A0;
        }
    </style>
@endsection
