<div class="wrap">
    <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
    
    <div class="sliding-panel-admin">
        <form id="sliding-panel-form">
            <?php wp_nonce_field('sliding_panel_nonce', 'sliding_panel_nonce'); ?>
            
            <table class="form-table">
                <tr>
                    <th scope="row">
                        <label for="custom_message"><?php _e('Custom Message', 'sliding-panel'); ?></label>
                    </th>
                    <td>
                        <input type="text" 
                               id="custom_message" 
                               name="custom_message" 
                               value="<?php echo esc_attr($custom_message); ?>" 
                               class="regular-text" 
                               placeholder="<?php _e('Enter your custom message', 'sliding-panel'); ?>" />
                        <p class="description">
                            <?php _e('This message will appear on the fixed button on the right side of your website.', 'sliding-panel'); ?>
                        </p>
                    </td>
                </tr>
            </table>
            
            <h2><?php _e('Button Colors', 'sliding-panel'); ?></h2>
            <table class="form-table">
                <tr>
                    <th scope="row">
                        <label for="sliding_panel_color1"><?php _e('Gradient Color 1', 'sliding-panel'); ?></label>
                    </th>
                    <td>
                        <input type="text" 
                               id="sliding_panel_color1" 
                               name="sliding_panel_color1" 
                               value="<?php echo esc_attr($color1); ?>" 
                               class="sliding-panel-color-picker" />
                    </td>
                </tr>
                <tr>
                    <th scope="row">
                        <label for="sliding_panel_color2"><?php _e('Gradient Color 2', 'sliding-panel'); ?></label>
                    </th>
                    <td>
                        <input type="text" 
                               id="sliding_panel_color2" 
                               name="sliding_panel_color2" 
                               value="<?php echo esc_attr($color2); ?>" 
                               class="sliding-panel-color-picker" />
                    </td>
                </tr>
            </table>
            <h2><?php _e('Category Buttons', 'sliding-panel'); ?></h2>
            
            <div id="buttons-container">
                <?php if (!empty($buttons)): ?>
                    <?php foreach ($buttons as $index => $button): ?>
                        <div class="button-row" data-index="<?php echo $index; ?>">
                            <table class="form-table">
                                <tr>
                                    <th scope="row">
                                        <label><?php _e('Button Name', 'sliding-panel'); ?></label>
                                    </th>
                                    <td>
                                        <input type="text" 
                                               name="buttons[<?php echo $index; ?>][name]" 
                                               value="<?php echo esc_attr($button['name']); ?>" 
                                               class="regular-text button-name" 
                                               placeholder="<?php _e('Enter button name', 'sliding-panel'); ?>" />
                                    </td>
                                </tr>
                                <tr>
                                    <th scope="row">
                                        <label><?php _e('WooCommerce Category', 'sliding-panel'); ?></label>
                                    </th>
                                    <td>
                                        <select name="buttons[<?php echo $index; ?>][category_slug]" class="category-select">
                                            <option value=""><?php _e('Select a category', 'sliding-panel'); ?></option>
                                            <?php
                                            $categories = get_terms(array(
                                                'taxonomy' => 'product_cat',
                                                'hide_empty' => false,
                                            ));
                                            foreach ($categories as $category):
                                            ?>
                                                <option value="<?php echo esc_attr($category->slug); ?>" 
                                                        <?php selected($button['category_slug'], $category->slug); ?>>
                                                    <?php echo esc_html($category->name); ?> (<?php echo $category->count; ?>)
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                        <input type="hidden" 
                                               name="buttons[<?php echo $index; ?>][category_name]" 
                                               value="<?php echo esc_attr($button['category_name']); ?>" 
                                               class="category-name" />
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="2">
                                        <button type="button" class="button button-secondary remove-button">
                                            <?php _e('Remove Button', 'sliding-panel'); ?>
                                        </button>
                                    </td>
                                </tr>
                            </table>
                            <hr>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            
            <p>
                <button type="button" id="add-button" class="button button-secondary">
                    <?php _e('Add New Button', 'sliding-panel'); ?>
                </button>
            </p>
            
            <p class="submit">
                <input type="submit" 
                       name="submit" 
                       id="submit" 
                       class="button button-primary" 
                       value="<?php _e('Save Settings', 'sliding-panel'); ?>" />
                <span id="save-status" class="save-status"></span>
            </p>
        </form>
        
        <div class="preview-section">
            <h2><?php _e('Preview', 'sliding-panel'); ?></h2>
            <p><?php _e('Save your settings and visit your website to see the sliding panel in action.', 'sliding-panel'); ?></p>
        </div>
    </div>
</div>