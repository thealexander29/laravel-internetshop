<form action="{{ route("{$entityName}.update", $entity->id) }}" method="post" enctype="multipart/form-data">
    @csrf
    @method('patch')
    @yield('form_data')
    @include('input.submit', ['value' => 'Редактировать'])
</form>
