<div class="me-3">
    <form action="{{ route("{$entityName}.delete", $entity->id) }}" method="post">
        @csrf
        @method('delete')
        <input type="submit" class="btn btn-danger" value="Удалить">
    </form>
</div>
