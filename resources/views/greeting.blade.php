<div>
    Current Unix timestamp {{time()}}
    @php
       $name = "Techsima";
       $age = 23;
       $count = 10;
       echo $name;  
       $collection = [1,2,3,4,5];
    @endphp
    {{-- @for ($i = 0; $i < $count; $i++)
        <h1>{{$i}}</h1>
    @endfor --}}
    @foreach ($collection as $item)
        {{-- <h1>First {{$loop->first}}</h1> --}}
        {{-- <h1>Last {{$loop->last}}</h1> --}}
        {{-- <h1>Index {{$loop->index}}</h1> --}}
        {{-- <h1>Iteration {{$loop->iteration}}</h1> --}}
        {{-- <h1>Remaining {{$loop->remaining}}</h1> --}}
        {{-- <h1>Count {{$loop->count}}</h1> --}}
        @foreach($collection as $item)
            <h1>Parent {{$loop->parent->first}}</h1>
        @endforeach
        {{-- this is the {{$item}} line <br/> --}}
        
    @endforeach

    {{-- @forelse ($collection as $item)
        {{$item}}
    @empty
        No record found!
    @endforelse --}}

    @if ($count<10)
        Ka ho aa gaila line pe n
    @elseif($count==10)
        Wah kya baat h
    @else
        Na chalal n
    @endif

    {{-- @switch($type)
        @case(1)
            
            @break
        @case(2)
            
            @break
        @default
            
    @endswitch --}}

    {{-- @while () --}}
        
    {{-- @endwhile --}}

    @unless (0)
        hello world
    @endunless

    @isset($count)
        
    @endisset
    @empty($record)
        
    @endempty
    @session('status')
        
    @endsession





</div>
