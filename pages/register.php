<?php /*$scripts = ['script.js'];*/ ?>
<?php require 'common/head.php'; ?>
<div class="sm:py flex justify-center" style="--sm-py: 12.5">
    <div class="max-w" style="--max-w: 104">
        <div class="card p" style="--p: 9">
            <img src="img/logo.png" class="h mx-auto block" style="--h: 7" />
            <div class="pb pt px" style="--pb: 13; --pt: 6; --px: 11">
                <p class="font-size text-muted text-center" style="--font-size: 0.9">
                    Let's get you started. Create your account by entering your details below.
                </p>
            </div>

            <form method="POST">
                <input type="hidden" name="csrf" value="<?= csrf_token() ?>">

                <div class="mb" style="--mb: 6">
                    <label class="label">Email</label><span class="text-danger"> *</span>
                    <input class="input" placeholder="Enter your email" name="email" />
                </div>

                <div class="mb" style="--mb: 6">
                    <label class="label">Password</label>
                    <div class="flex w-full">
                        <input
                            name="password"
                            type="password"
                            placeholder="Enter your password"
                            class="input rounded-r-none" />
                        <div @click="passwordVisible = !passwordVisible" class="password-eye-box">
                            <span
                                :class="{
                    'mdi mdi-eye-off-outline': passwordVisible,
                    'mdi mdi-eye-outline': !passwordVisible,
                    }"></span>
                        </div>
                    </div>
                </div>

                <div class="mb" style="--mb: 6">
                    <input id="cb" type="checkbox" class="checkbox" />
                    <label class="label" for="cb">I accept <a class="color" style="--color: rgb(114,124,245)" href="/">Terms and Conditions</a></label>
                </div>
                <div class="w-full flex justify-center">
                    <button type="submit" class="btn btn-primary" @click="submit" :disabled="loading">
                        Sign Up
                    </button>
                    <?php if (isset($error)): ?>
                        <p class="color" style="--color: red"><?= $error ?></p>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>
</div>
<?php require 'common/head-end.php'; ?>