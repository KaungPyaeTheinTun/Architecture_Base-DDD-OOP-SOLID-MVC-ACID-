<?php require BASE_PATH . '/view/layout/header.php'; ?>

<div class="section page suggest-page">
    <div class="wrapper">

        <h1>Suggest a median items</h1>
        <br><br>
        <?php if (!empty($errors)): ?>
            <div class="message">
                <?php foreach ($errors as $field => $msgs): ?>
                    <?php foreach ($msgs as $msg): ?>
                        <p><?= htmlspecialchars($msg) ?></p>
                    <?php endforeach; ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
            <form method="post" class="suggest-form" action="">

                <div class="form-group">
                    <label for="name">Name (required)</label>
                    <input type="text" id="name" name="name" value="<?php if (isset($name))
                                                                        echo $name; ?>">
                </div>

                <div class="form-group">
                    <label for="email">Email (required)</label>
                    <input type="text" id="email" name="email" value="<?php if (isset($email))
                                                                            echo $email; ?>">
                </div>

                <div class="form-group">
                    <label for="category">Category (required)</label>
                    <select id="category" name="category">
                        <option value="" disabled selected>Select One</option>

                        <?php
                        foreach (($categories ?? []) as $cat) {
                            $val = is_array($cat) ? ($cat['category'] ?? reset($cat)) : $cat;
                            echo "<option value=\"" . htmlspecialchars($val) . "\"";

                            if (isset($category) && $category === $val) {
                                echo " selected";
                            }

                            echo ">" . htmlspecialchars($val) . "</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="title">Title (required)</label>
                    <input type="text" id="title" name="title" value="<?php if (isset($title))
                                                                            echo $title; ?>">
                </div>

                <div class="form-group">
                    <label for="format">Format</label>
                    <select id="format" name="format">
                        <option value="" disabled selected>Select One</option>

                        <?php
                        foreach (($formats ?? []) as $category => $optgroups) {
                            echo "<optgroup label=\"" . htmlspecialchars($category) . "\">";

                            foreach ($optgroups as $optgroup) {
                                $fmt = is_array($optgroup) ? ($optgroup['format'] ?? ($optgroup['name'] ?? reset($optgroup))) : $optgroup;
                                echo "<option value=\"" . htmlspecialchars($fmt) . "\"";

                                if (isset($format) && $format == $fmt) {
                                    echo " selected";
                                }

                                echo ">" . htmlspecialchars($fmt) . "</option>";
                            }

                            echo "</optgroup>";
                        }
                        ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="genre">Genre</label>
                    <select id="genre" name="genre">
                        <option value="" disabled selected>Select One</option>

                        <?php
                        foreach (($genres ?? []) as $category => $options) {
                            echo "<optgroup label=\"$category\">";
                            foreach ($options as $option) {
                                $g = is_array($option) ? ($option['genre'] ?? ($option['name'] ?? reset($option))) : $option;
                                echo "<option value=\"" . htmlspecialchars($g) . "\"";

                                if (isset($genre) && $genre == $g) {
                                    echo " selected";
                                }

                                echo ">" . htmlspecialchars($g) . "</option>";
                            }

                            echo "</optgroup>";
                        }
                        ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="year">Year</label>
                    <input type="text" id="year" name="year" value="<?php if (isset($year))
                                                                        echo $year; ?>">
                </div>

                <div class="form-group">
                    <label for="details">Additional Details</label>
                    <textarea name="details" id="details"><?php
                                                            if (isset($details))
                                                                echo htmlspecialchars($details);
                                                            ?></textarea>
                </div>

                <div class="form-group" style="display:none">
                    <label for="address">Address</label>
                    <input type="text" id="address" name="address">
                    <p>Please leave this field blank</p>
                </div>
                <input type="submit" value="Send" class="btn">

            </form>

    </div>
</div>

<?php require BASE_PATH . '/view/layout/footer.php'; ?>