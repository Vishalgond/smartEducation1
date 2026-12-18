@php
    echo url()->current()."<br>";
    echo url()->full()."<br>";
    echo url()->previous()."<br>";
    echo url()->previousPath()."<br>";
@endphp
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
  </head>
  <body>
    <div class="container">
        <div class="row">
            @session('success')
                {{$value}}
            @endsession
            <table class="table">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Email</th>
                        <th scope="col">Phone</th>
                        <th scope="col">Menu</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($record as $rec)
                        <tr>
                            <th scope="row">{{$rec->id}}</th>
                            <td>{{$rec->email}}</td>
                            <td>{{$rec->phone}}</td>
                            <td>{{$rec->menu}}</td>
                            <td>
                                <a href="{{route('delete-data',$rec->id)}}"><i class="fa fa-trash text-danger"></i></a>
                                <a href="{{route('edit-data',$rec->id)}}"><i class="fa fa-edit text-success"></i></a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            {{$record->links('pagination::bootstrap-5')}}
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>