<?php
// فرم مشترک ثبت و ویرایش خبر.
// متغیرهای لازم: $title, $category, $body, $email, $source, $important,
// $validator, $submitLabel
?>
<form method="post" class="card form-card" novalidate>
    <div class="field">
        <label for="title">عنوان خبر *</label>
        <input type="text" id="title" name="title"
               value="<?php echo e($title); ?>">
        <?php show_error($validator->error('title')); ?>
    </div>

    <div class="field">
        <label for="category">دسته‌بندی *</label>
        <select id="category" name="category">
            <option value="">-- انتخاب کنید --</option>
            <?php foreach (get_categories() as $key => $label): ?>
                <option value="<?php echo e($key); ?>"
                    <?php if ($category === $key) { echo 'selected'; } ?>>
                    <?php echo e($label); ?>
                </option>
            <?php endforeach; ?>
        </select>
        <?php show_error($validator->error('category')); ?>
    </div>

    <div class="field">
        <label for="body">متن خبر *</label>
        <textarea id="body" name="body" rows="7"><?php echo e($body); ?></textarea>
        <?php show_error($validator->error('body')); ?>
    </div>

    <div class="field">
        <label for="author_email">ایمیل نویسنده *</label>
        <input type="email" id="author_email" name="author_email"
               dir="ltr" value="<?php echo e($email); ?>">
        <?php show_error($validator->error('author_email')); ?>
    </div>

    <div class="field">
        <label for="source">آدرس منبع خبر <span class="hint">(اختیاری)</span></label>
        <input type="text" id="source" name="source"
               dir="ltr" placeholder="https://example.com/news"
               value="<?php echo e($source); ?>">
        <?php show_error($validator->error('source')); ?>
    </div>

    <div class="field">
        <label class="check">
            <input type="checkbox" name="important" value="1"
                <?php if ($important) { echo 'checked'; } ?>>
            این خبر مهم است و بالای صفحه برچسب «مهم» بگیرد
        </label>
    </div>

    <button type="submit"><?php echo e($submitLabel); ?></button>
</form>
