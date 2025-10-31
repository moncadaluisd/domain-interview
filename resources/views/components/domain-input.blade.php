<div class="card bg-white shadow-lg border-0">

    <div class="card-body">

        <form action="{{ isset($model) && $model->id ? route('domains.update', $model->id) : route('domains.store') }}" method="POST">
            @csrf
            @if(isset($model) && $model->id)
                @method('PUT')
            @endif
            <div class="form-group">
                <label for="domain" class="form-label">{{ isset($model) && $model->id ? __('Update Domain') : __('Add Domain') }}</label>
                <div class="input-group mb-3">
                    <input type="text" id="domain-input" class="form-control" placeholder="example.com" aria-label="Domain"
                        aria-describedby="button-addon2" name="domain" value="{{ isset($model) && $model->id ? $model->domain : old('domain') }}">
                    <button class="btn btn-primary" type="submit" id="button-addon2">{{ isset($model) && $model->id ? __('Update Domain') : __('Add Domain') }}</button>
                </div>
                @error('domain')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
        </form>
    </div>
</div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const domainInput = document.getElementById('domain-input');

        if (domainInput) {
            function cleanDomain(value) {
                if (!value) return '';

                let cleaned = value.replace(/^https?:\/\//, '');

                cleaned = cleaned.replace(/^www\./, '');

                cleaned = cleaned.split('/')[0];

                return cleaned;
            }

            domainInput.addEventListener('paste', function(e) {
                setTimeout(() => {
                    this.value = cleanDomain(this.value);
                }, 0);
            });

            domainInput.addEventListener('input', function(e) {
                const cursorPosition = this.selectionStart;
                const originalLength = this.value.length;
                const cleanedValue = cleanDomain(this.value);
                const lengthDiff = originalLength - cleanedValue.length;

                this.value = cleanedValue;

                this.setSelectionRange(cursorPosition - lengthDiff, cursorPosition - lengthDiff);
            });
        }
    });
</script>
@endpush
