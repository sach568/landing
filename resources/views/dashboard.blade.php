@extends('layouts.app')

@section('title', 'Dashboard - Form Submissions')

@section('content')
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Form Submissions Dashboard</h1>
    <a href="{{ route('home') }}" class="btn btn-outline-primary">Back to Home</a>
  </div>

  <div class="card shadow">
    <div class="card-body">

      {{-- Success Message --}}
      @if(session('success'))
        <div class="alert alert-success">
          {{ session('success') }}
        </div>
      @endif

      @if($submissions->isEmpty())
        <div class="text-center py-5">
          <h4>No submissions yet</h4>
          <p>Submit the form on the homepage to see data here</p>
        </div>
      @else

        <div class="table-responsive">
          <table class="table table-striped table-hover align-middle">
            <thead class="table-dark">
              <tr>
                <th>#</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Subject</th>
                <th>Message</th>
                <th>Submitted At</th>
                <th>Actions</th>
              </tr>
            </thead>

            <tbody>
              @foreach($submissions as $submission)
                <tr>
                  {{-- Serial Number --}}
                  <td>
                    {{ ($submissions->currentPage() - 1) * $submissions->perPage() + $loop->iteration }}
                  </td>

                  <td>{{ $submission->name }}</td>
                  <td>{{ $submission->email }}</td>
                  <td>{{ $submission->phone }}</td>
                  <td>{{ $submission->subject ?? 'N/A' }}</td>
                  <td>{{ \Illuminate\Support\Str::limit($submission->message, 30) }}</td>
                  <td>{{ $submission->created_at->format('M d, Y H:i') }}</td>

                  <td>
                    <div class="btn-group" role="group">
                      <a href="{{ route('submissions.edit', $submission) }}" class="btn btn-sm btn-outline-primary">
                        Edit
                      </a>

                      <form action="{{ route('submissions.destroy', $submission) }}" method="POST">
                        @csrf
                        @method('DELETE')

                        <button type="button" class="btn btn-sm btn-outline-danger" onclick="confirmDelete(this.form)">
                          Delete
                        </button>
                      </form>
                    </div>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>

        <div class="d-flex justify-content-center mt-4">
          {{ $submissions->links() }}
        </div>

      @endif
    </div>
  </div>
@endsection

{{-- SweetAlert CDN --}}
@section('scripts')
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <script>
    function confirmDelete(form) {
      Swal.fire({
        title: 'Are you sure?',
        text: 'This record will be deleted permanently!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it',
        cancelButtonText: 'Cancel'
      }).then((result) => {
        if (result.isConfirmed) {
          form.submit();
        }
      });
    }
  </script>
@endsection