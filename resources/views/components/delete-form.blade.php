@props([
    'action',
    'message' => 'Are you sure you want to delete this record?',
])

<form class="inline" method="POST" action="{{ $action }}"
      onsubmit="return confirm('{{ $message }}')">
    @csrf
    @method('DELETE')

    <button type="submit" class="cursor-pointer rounded-md bg-red-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-red-700">Delete</button>
</form>
