@extends('layouts.app')

@section('title', 'Edit Submission')

@section('content')
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card shadow">
        <div class="card-header bg-warning">
          <h4 class="mb-0">Edit Submission #{{ $formSubmission->id }}</h4>
        </div>
        <div class="card-body">
          <form action="{{ route('submissions.update', $formSubmission) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
              <label for="name" class="form-label">Full Name *</label>
              <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name"
                value="{{ old('name', $formSubmission->name) }}" required>
            </div>

            <div class="mb-3">
              <label for="email" class="form-label">Email Address *</label>
              <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email"
                value="{{ old('email', $formSubmission->email) }}" required>
            </div>

            <div class="mb-3">
              <label for="phone" class="form-label">Phone Number *</label>
              <input type="tel" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone"
                value="{{ old('phone', $formSubmission->phone) }}" required>
            </div>

            <div class="mb-3">
              <label for="subject" class="form-label">Subject</label>
              <input type="text" class="form-control @error('subject') is-invalid @enderror" id="subject" name="subject"
                value="{{ old('subject', $formSubmission->subject) }}">
            </div>

            <div class="mb-3">
              <label for="message" class="form-label">Message</label>
              <textarea class="form-control @error('message') is-invalid @enderror" id="message" name="message"
                rows="4">{{ old('message', $formSubmission->message) }}</textarea>
            </div>

            <div class="d-grid gap-2">
              <button type="submit" class="btn btn-warning">Update Record</button>
              <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
@endsection