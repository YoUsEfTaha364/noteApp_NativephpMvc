<?php if (empty($tasks)): ?>
    <p style="color: gray; font-style: italic; text-align: center; margin-top: 20px;">
        No tasks found for this user.
    </p>
<?php else: ?>
    <div style="display: flex; flex-direction: column; gap: 12px; margin-top: 20px;">
        <?php foreach ($tasks as $task): ?>
            <div style="background: #fff; border: 1px solid #ddd; border-radius: 10px; padding: 15px; 
                        box-shadow: 0 2px 6px rgba(0,0,0,0.08); transition: transform 0.2s;">
                <h3 style="margin: 0; font-size: 18px; color: #333;">
                    <?= htmlspecialchars($task['description']) ?>
                </h3>
                <p style="margin: 5px 0 0; color: #666; font-size: 14px;">
                    <?= htmlspecialchars($task['content']) ?>
                </p>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
