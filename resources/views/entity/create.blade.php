<form action="{{ route("{$entityName}.store") }}" method="post" enctype="multipart/form-data">
    @csrf
    @yield('form_data')
    @include('input.submit', ['value' => 'Добавить'])
</form>
