@extends("layout.app")

@section('content')
    <div class="card">
        <div class="card-body">
            {{$screeningResult['message']}}
            <table class="table">
                <tr>
                    <th>
                        Name
                    </th>
                    <td>
                        {{$screeningResult['data']->name}}
                    </td>
                </tr>
                <tr>
                    <th>
                        Date Of Birth
                    </th>
                    <td>
                        {{$screeningResult['data']->date_of_birth}}
                    </td>
                </tr>
                <tr>
                    <th>
                        Frequency
                    </th>
                    <td>

                        @if($screeningResult['data']->frequency->value == 'Daily')
                            {{ $screeningResult['data']->daily_frequency}} Days a week
                        @else
                            {{$screeningResult['data']->frequency}}
                        @endif
                    </td>
                </tr>
                <tr>
                    <th>
                        Cohort
                    </th>
                    <td>
                        {{$screeningResult['data']->cohort}}
                    </td>
                </tr>
            </table>
        </div>
    </div>
@endsection