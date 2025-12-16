@extends("layout.app")

@section('content')
    <div class="card">
        <div class="card-header">
            Screening Form
        </div>
        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form action="{{ route('screening') }}" method="POST">
                @csrf
                <div class="form-group mb-4">
                    <label for="name">Name:</label>
                    <input id="name" name="name" type="text" placeholder="name"
                           class="form-control @error('name') is-invalid @enderror" required
                           value="{{ old('name') }}">
                    @error('name')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>

                <div class="form-group mb-4">
                    <label for="dateOfBirth">Date of birth:</label>
                    <input id="dateOfBirth" name="date_of_birth" type="date" placeholder="Date of birth"
                           class="form-control @error('date_of_birth') is-invalid @enderror"
                           value="{{ old('date_of_birth') }}" required>
                    @error('date_of_birth')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>

                <div class="form-group mb-4">
                    <label for="frequency">Frequency:</label>
                    <select name="frequency" id="frequency" class="form-control" required>
                        <option value=""></option>
                        @foreach($frequency as $f)
                            <option  @selected(old('frequency') == $f->value) value="{{ $f }}">{{ $f }}</option>
                        @endforeach
                    </select>
                    @error('frequency')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
                @php
                    $showDaily = old('frequency') == 'Daily' || $errors->has('dailyFrequency');
                @endphp

                <div class="form-group mb-2" id="daily-wrapper" style="display:none;">
                    <label for="dailyFrequency">Daily Frequency:</label>
                    <small>Required if Frequency is Daily</small>
                    <select name="dailyFrequency" id="dailyFrequency"
                            class="form-control @error('dailyFrequency') is-invalid @enderror">
                        <option value=""></option>
                        @foreach($dailyFrequencies as $df)
                            <option value="{{ $df }}" @selected(old('dailyFrequency') == $df->value)>{{ $df }}</option>
                        @endforeach
                    </select>
                    @error('dailyFrequency')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
                <button class="btn btn-success">Submit</button>
            </form>
        </div>
    </div>

    <script>
        const freq = document.getElementById('frequency');
        const daily = document.getElementById('daily-wrapper');

        function toggle() {
            daily.style.display = freq.value === 'Daily' ? 'block' : 'none';
        }

        toggle();
        freq.addEventListener('change', toggle);
    </script>
@endsection