@extends('layouts.master')
@section('page_title', 'My Dashboard')
@section('content')

    @if(Qs::userIsTeamSA())
       <div class="row">
           <div class="col-sm-6 col-xl-3">
               <a href="{{ route('users.index') }}" onclick="setActiveTab('ut-{{ Qs::hash(Qs::getUserTypeByName('Student')->id) }}')" class="text-white">
                   <div class="card card-body bg-blue-400 has-bg-image" style="cursor: pointer; transition: all 0.3s ease;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                       <div class="media">
                           <div class="media-body">
                               <h3 class="mb-0">{{ $users->where('user_type', 'student')->count() }}</h3>
                               <span class="text-uppercase font-size-xs font-weight-bold">Total Students</span>
                           </div>

                           <div class="ml-3 align-self-center">
                               <i class="icon-users4 icon-3x opacity-75"></i>
                           </div>
                       </div>
                   </div>
               </a>
           </div>

           <div class="col-sm-6 col-xl-3">
               <a href="{{ route('users.index') }}" onclick="setActiveTab('ut-{{ Qs::hash(Qs::getUserTypeByName('Teacher')->id) }}')" class="text-white">
                   <div class="card card-body bg-danger-400 has-bg-image" style="cursor: pointer; transition: all 0.3s ease;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                       <div class="media">
                           <div class="media-body">
                               <h3 class="mb-0">{{ $users->where('user_type', 'teacher')->count() }}</h3>
                               <span class="text-uppercase font-size-xs">Total Teachers</span>
                           </div>

                           <div class="ml-3 align-self-center">
                               <i class="icon-users2 icon-3x opacity-75"></i>
                           </div>
                       </div>
                   </div>
               </a>
           </div>

           <div class="col-sm-6 col-xl-3">
               <a href="{{ route('users.index') }}" onclick="setActiveTab('ut-{{ Qs::hash(Qs::getUserTypeByName('Admin')->id) }}')" class="text-white">
                   <div class="card card-body bg-success-400 has-bg-image" style="cursor: pointer; transition: all 0.3s ease;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                       <div class="media">
                           <div class="mr-3 align-self-center">
                               <i class="icon-pointer icon-3x opacity-75"></i>
                           </div>

                           <div class="media-body text-right">
                               <h3 class="mb-0">{{ $users->where('user_type', 'admin')->count() }}</h3>
                               <span class="text-uppercase font-size-xs">Total Administrators</span>
                           </div>
                       </div>
                   </div>
               </a>
           </div>

           <div class="col-sm-6 col-xl-3">
               <a href="{{ route('users.index') }}" onclick="setActiveTab('ut-{{ Qs::hash(Qs::getUserTypeByName('Parent')->id) }}')" class="text-white">
                   <div class="card card-body bg-indigo-400 has-bg-image" style="cursor: pointer; transition: all 0.3s ease;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                       <div class="media">
                           <div class="mr-3 align-self-center">
                               <i class="icon-user icon-3x opacity-75"></i>
                           </div>

                           <div class="media-body text-right">
                               <h3 class="mb-0">{{ $users->where('user_type', 'parent')->count() }}</h3>
                               <span class="text-uppercase font-size-xs">Total Parents</span>
                           </div>
                       </div>
                   </div>
               </a>
           </div>
       </div>
       @endif

    {{--Events Calendar Begins--}}
    <div class="card">
        <div class="card-header header-elements-inline">
            <h5 class="card-title">School Events Calendar</h5>
         {!! Qs::getPanelOptions() !!}
        </div>

        <div class="card-body">
            <div class="fullcalendar-basic"></div>
        </div>
    </div>
    {{--Events Calendar Ends--}}

    <script>
        function setActiveTab(tabId) {
            // Store the tab ID in sessionStorage so it persists across page loads
            sessionStorage.setItem('activeUserTab', tabId);
            console.log('Stored tab ID:', tabId);
        }
    </script>
    @endsection
