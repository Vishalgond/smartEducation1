<!doctype html>
<html>
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    @vite('resources/css/app.css')
    <style>
    .btn {
        background-color: var(--color-emerald-400);
        &:hover {
            background-color: var(--color-emerald-400);
        }
    }
    </style>
  </head>
  <body>
    @include('layout.header',['key'=>'index'])
    <button class="btn">Save changes</button>
    @includeIf('layout.footer1')
  </body>
</html>