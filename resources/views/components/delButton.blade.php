@props(['user'])
<form id="delete-form-{{ $user->id }}" action="{{ route('user.del', ['user' => $user->id]) }}" method="POST">
    @csrf
    @method('delete')
    <button type="button" class="bnt-danger" onclick="confirmDel({{ $user->id }})">Apagar</button>
</form>
