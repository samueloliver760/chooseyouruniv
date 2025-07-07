@extends('layouts.backend');
 <title>Dashboard</title>

@section('content')    
    @if(Auth::user()->user_role_id == 'R-001') 
    <div>
    </div>
    @endif

    @if(Auth::user()->user_role_id == 'R-002') 
    <div>
    </div>
    @endif

    @if(Auth::user()->user_role_id == 'R-003') 
    <div>
    </div>
    @endif
@endsection