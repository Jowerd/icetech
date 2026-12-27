<div class="form-check form-switch">
    <input type="hidden" name="is_visible" value="0">
    <input class="form-check-input" type="checkbox" name="is_visible" id="isVisible" value="1"
           @checked(old('is_visible', $product->is_visible ?? true))>
    <label class="form-check-label" for="isVisible">საიტზე გამოჩენა</label>
</div>
