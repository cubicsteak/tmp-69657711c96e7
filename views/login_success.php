<h1><?php echo $provider; ?> 로그인 성공!</h1>
<ul>
    <li>ID: <?php echo $user->identifier ?? ''; ?></li>
    <li>이름: <?php echo $user->displayName ?? ''; ?></li>
    <li>이메일: <?php echo $user->email ?? ''; ?></li>
</ul>
<img src="<?php echo $user->photoURL ?? ''; ?>">
<br>
<a href="/">홈으로 돌아가기</a>

<pre><?php print_r($debug); ?></pre>
