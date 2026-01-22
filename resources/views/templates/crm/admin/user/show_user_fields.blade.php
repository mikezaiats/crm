<tr>
    <td>{{__('content.profile_picture')}}</td>
        <td>
            @if(empty($user->profile_pic))
                <img width="150px" src="{{ asset_local('templates/pub/imgs/mini-dark-logo.png') }}" />
            @else
                <img width="150px" src="{{ asset('/storage/users/'. $user->profile_pic) }}" />
            @endif
        </td>
    </tr>
<tr>
    <td>{{__('content.name')}}</td>
    <td>{{ $user->first_name ." " . $user->last_name}}</td>
</tr>
<tr>
    <td>{{__('content.email')}}</td>
    <td>{{ $user->email}}</td>
</tr>

@if ($user->gender)
    <tr>
        <td>{{__('content.gender')}}</td>
        <td>{{ $user->gender }}</td>
    </tr>
@endif

@if ($user->birthdate)
    <tr>
        <td>{{__('content.birthdate')}}</td>
        <td>{{ $user->birthdate }}</td>
    </tr>
@endif

@if ($user->phone )
    <tr>
        <td>{{__('content.phone_number')}}</td>
        <td>{{ $user->phone }}</td>
    </tr>
@endif

@if ($user->city )
    <tr>
        <td>{{__('content.city')}}</td>
        <td>{{ $user->city }}</td>
    </tr>
@endif

@if ($user->address)
    <tr>
        <td>{{__('content.address')}}</td>
        <td>{{ $user->address }}</td>
    </tr>
@endif

@if ($user->country)
    <tr>
        <td>{{__('content.country')}}</td>
        <td>{{ ( $user->country ? $user->country->name : "" )}}</td>
    </tr>
@endif
