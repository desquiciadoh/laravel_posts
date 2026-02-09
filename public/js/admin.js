@if(session('success'))
  alert('{{ session('success') }}');
@elseif(session('info'))
  alert('{{ session('info') }}');
@endif
