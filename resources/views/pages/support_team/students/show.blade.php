@extends('layouts.master')
@section('page_title', 'Student Profile - '.$sr->user->name)
@section('content')
<div class="row">
    <div class="col-md-3 text-center">
        <div class="card">
            <div class="card-body">
                <img style="width: 150px; height: 150px; object-fit: cover;" src="{{ $sr->user->photo }}" alt="photo" class="rounded-circle" onerror="this.src='{{ asset('global_assets/images/user.png') }}'">
                <br>
                <h3 class="mt-3">{{ $sr->user->name }}</h3>
                <p class="text-muted">Student</p>
            </div>
        </div>
    </div>
    <div class="col-md-9">
        <div class="card">
            <div class="card-body">
                <ul class="nav nav-tabs nav-tabs-highlight">
                    <li class="nav-item">
                        <a href="#" class="nav-link active">{{ $sr->user->name }}</a>
                    </li>
                </ul>

                <div class="tab-content">
                    {{--Basic Info--}}
                    <div class="tab-pane fade show active" id="basic-info">
                        <table class="table table-bordered">
                            <tbody>
                            <tr>
                                <td class="font-weight-bold" style="width: 30%;">Name</td>
                                <td>{{ $sr->user->name }}</td>
                            </tr>
                            <tr>
                                <td class="font-weight-bold">StudentID</td>
                                <td>{{ $sr->user->username }}</td>
                            </tr>
                            <tr>
                                <td class="font-weight-bold">Admission Number</td>
                                <td>{{ $sr->adm_no }}</td>
                            </tr>
                            <tr>
                                <td class="font-weight-bold">Class</td>
                                <td>{{ $sr->my_class->name.' '.$sr->section->name }}</td>
                            </tr>
                            <tr>
                                <td class="font-weight-bold">Year Admitted</td>
                                <td>{{ $sr->year_admitted }}</td>
                            </tr>
                            <tr>
                                <td class="font-weight-bold">First Name</td>
                                <td>{{ $sr->user->first_name }}</td>
                            </tr>
                            <tr>
                                <td class="font-weight-bold">Last Name</td>
                                <td>{{ $sr->user->last_name }}</td>
                            </tr>
                            <tr>
                                <td class="font-weight-bold">Father/Guardian Name</td>
                                <td>{{ $sr->user->guardian_name }}</td>
                            </tr>
                            <tr>
                                <td class="font-weight-bold">Gender</td>
                                <td>{{ $sr->user->gender }}</td>
                            </tr>
                            <tr>
                                <td class="font-weight-bold">Date of Birth</td>
                                <td>{{ $sr->user->dob }}</td>
                            </tr>
                            <tr>
                                <td class="font-weight-bold">Address</td>
                                <td>{{ $sr->user->address }}</td>
                            </tr>
                            @if($sr->user->email)
                            <tr>
                                <td class="font-weight-bold">Email</td>
                                <td>{{ $sr->user->email }}</td>
                            </tr>
                            @endif
                            @if($sr->user->phone)
                                <tr>
                                    <td class="font-weight-bold">Phone</td>
                                    <td>{{ $sr->user->phone }}</td>
                                </tr>
                            @endif
                            @if($sr->user->phone2)
                                <tr>
                                    <td class="font-weight-bold">Father/Guardian Phone</td>
                                    <td>{{ $sr->user->phone2 }}</td>
                                </tr>
                            @endif
                            @if($sr->user->student_cnic)
                                <tr>
                                    <td class="font-weight-bold">Student CNIC/B-Form</td>
                                    <td>{{ $sr->user->student_cnic }}</td>
                                </tr>
                            @endif
                            @if($sr->user->guardian_cnic)
                                <tr>
                                    <td class="font-weight-bold">Guardian CNIC</td>
                                    <td>{{ $sr->user->guardian_cnic }}</td>
                                </tr>
                            @endif
                            @if($sr->user->bg_id)
                            <tr>
                                <td class="font-weight-bold">Blood Group</td>
                                <td>{{ $sr->user->blood_group->name }}</td>
                            </tr>
                            @endif
                            @if($sr->user->nal_id)
                            <tr>
                                <td class="font-weight-bold">Nationality</td>
                                <td>{{ $sr->user->nationality->name }}</td>
                            </tr>
                            @endif
                            @if($sr->user->country_id)
                            <tr>
                                <td class="font-weight-bold">Country</td>
                                <td>{{ $sr->user->country->name }}</td>
                            </tr>
                            @endif
                            @if($sr->user->state_id)
                            <tr>
                                <td class="font-weight-bold">State</td>
                                <td>{{ $sr->user->state->name }}</td>
                            </tr>
                            @endif
                            @if($sr->user->lga_id)
                            <tr>
                                <td class="font-weight-bold">City</td>
                                <td>{{ $sr->user->lga->name }}</td>
                            </tr>
                            @endif
                            @if($sr->my_parent_id)
                                <tr>
                                    <td class="font-weight-bold">Parent</td>
                                    <td>
                                        <span><a target="_blank" href="{{ route('users.show', Qs::hash($sr->my_parent_id)) }}">{{ $sr->my_parent->name }}</a></span>
                                    </td>
                                </tr>
                            @endif
                            @if($sr->dorm_id)
                                <tr>
                                    <td class="font-weight-bold">Dormitory</td>
                                    <td>{{ $sr->dorm->name.' '.$sr->dorm_room_no }}</td>
                                </tr>
                            @endif

                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>


    {{--Student Profile Ends--}}

@endsection
