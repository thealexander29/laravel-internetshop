<div class="me-3">
    <form action="{{ route("{$route}", $entity->id) }}" method="post">
        @csrf
        @method('patch')
        <input type="submit" class="btn {{ $class }}" value="{{ $value }}">
    </form>
</div>
