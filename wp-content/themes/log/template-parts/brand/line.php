<?php
/**
 * Chapter 08, the thin line. Every specimen here is the site's own component (inc/lines.php, lines.css), not a
 * picture of one: change the line system and this chapter follows. Measures are read from the live tokens.
 */

// Each kind with the job it does: [specimen markup, name, text].
$lines = [
	[ '<span class="bk-spec bk-spec--axis">' . log_line( 'solid', [ 'draw' => '' ] ) . '<i style="--at:0"></i><i style="--at:.5"></i><i style="--at:1"></i></span>', 'רציף', 'מה שקיים או אושר: מבנה העמוד, צירים, שלב שהסתיים.' ],
	[ '<span class="bk-spec bk-spec--plan">' . log_line( 'solid', [ 'draw' => '' ] ) . log_line( 'dashed', [ 'draw' => '' ] ) . '<small>קיים</small><small>מתוכנן</small></span>', 'מקווקו', 'רק מה שלא קיים בפועל. ממשיך קו רציף בדיוק במקום שבו הקיים נגמר.' ],
	[ '<span class="bk-spec bk-spec--switch">' . log_line( 'switch', [ 'at' => 45, 'draw' => '' ] ) . '<small>על הנייר</small><small>בשטח</small></span>', 'מחליף צבע', 'אפור עד הנקודה שבה אנחנו נכנסים, ומשם כתום. המעבר רך וקצר.' ],
	[ '<span class="bk-spec bk-spec--dot">' . log_line( 'dot', [ 'draw' => '' ] ) . '</span>', 'קו עם נקודה', 'הקו מתחמם לכתום לקראת הסוף ונגמר בנקודה. הנקודה היא סוף הקו, לא תוספת.' ],
	[ '<span class="bk-spec bk-spec--cross">' . log_line( 'cross', [ 'at' => 50, 'draw' => '' ] ) . '</span>', 'חוצה, עם נקודה', 'קווים נחתכים ולא מתעגלים. הנקודה יושבת בחיתוך, ובו הקו מתחיל להיות כתום.' ],
];

$circles = [
	[ 'full', '7<small>מועדים</small>', 'מלא', 'מספר שסופרים: כמה מועדים, כמה פרויקטים. המילה בתוך העיגול, מתחת למספר.' ],
	[ 'dashed', '3<small>מתוכננים</small>', 'מקווקו', 'מה שמתוכנן ועוד לא קרה. לא סביב אנשים.' ],
	[ 'split', 'person-3.jpg', 'מפוצל', 'מסגרת לאדם: תמונה או מספור בצוות. ארבעה רבעים, כתום ואפור לסירוגין, כמו בלוגו.' ],
	[ 'halves', 'person-6.jpg', 'שני חצאים, בשחור', 'מסגרת לאדם בקו שחור: שני חצאים, חיתוך למעלה ולמטה. בלי צבע.' ],
];

// When what: [sample markup, name, when, not].
$when = [
	[ log_line( 'solid', [ 'draw' => '' ] ), 'קו רציף', 'מבנה העמוד, צירים וגרפים. כל מה שקיים או קרה. באתר: שלבים שהפרויקט עבר.', 'לא נעצר באמצע. לא עובר על פנים.' ],
	[ log_line( 'dashed', [ 'draw' => '' ] ), 'קו מקווקו', 'תכנון שעוד לא נבנה, או קו ייחוס. באתר: השלבים שעוד לפני הפרויקט.', 'לא כקישוט, לא על צילום, לא סביב אנשים.' ],
	[ log_line( 'switch', [ 'at' => 50, 'draw' => '' ] ), 'קו מחליף צבע', 'הרגע שבו תוכנית יוצאת מהנייר לשטח. באתר: הקו בצד העמוד, כתום עד המקום שאליו הגעתם.', 'פעם אחת בקו, ורק כשיש לזה משמעות.' ],
	[ '<span class="bk-when__axis"><i></i><b></b></span>', 'נקודה על ציר', 'עכשיו: על הקו, בשנתה של החודש או השלב שבו אנחנו. אחת בציר.', 'לא מעל הקו ולא לידו. לא על כל שנתה.' ],
	[ '<span class="bk-when__pin"><b></b><i></i></span>', 'נקודה על מפה', 'מקום: נעץ, נקודה על גבעול דק שעולה אל התווית. סביב הנקודה הילה כתומה שקופה.', 'בלי טיפת מיקום, בלי אייקון. תווית בזכוכית, לא בקופסה.' ],
	[ log_circle( 'full', '7', [ 'draw' => '' ] ), 'עיגול מלא', 'מספר שסופרים, והמילה שלו בתוכו.', 'לא סביב תמונה. לא עיגול בתוך עיגול.' ],
	[ log_bk_person( 'person-3.jpg' ), 'עיגול מפוצל', 'אדם: מסגרת לתמונה, או מספור בעמוד הצוות.', 'בלי תג מספר על התמונה. בלי עיגול נוסף סביבו.' ],
	[ log_bk_quarters( 2 ), 'רבעי ה־O', 'שלב, פרק, איפה אנחנו (05, "ה־O ככלי"). רבע כתום אחד.', 'לא הלוגו עצמו: הלוגו רק בשער, בסגירה ובפוטר.' ],
];
?>
<?php log_bk_open( '08', 'קו אחד, באותו עובי', 'bk-lines' ); ?>
	<?php log_bk_head( '08', 'קו אחד, באותו עובי', 'כל הקווים בשפה דקים ובאותו עובי. הם נמשכים עד הקצה וחוצים זה את זה.' ); ?>
	<ul class="bk-lines__kinds">
		<?php foreach ( $lines as [ $spec, $name, $text ] ) : ?>
			<li>
				<?php echo $spec; // phpcs:ignore WordPress.Security.EscapeOutput -- built and escaped in log_line() ?>
				<h3><?php echo esc_html( $name ); ?></h3>
				<p><?php echo esc_html( $text ); ?></p>
			</li>
		<?php endforeach; ?>
	</ul>
	<?php
	log_bk_rules( [
		[ 'עובי', 'פיקסל אחד בשקף 1280, 1.5 באתר, 2 בפוסט 1080. אותו עובי לכל הקווים ולכל העיגולים בעמוד.' ],
		[ 'לא עבה', 'מסגרת נבנית מקווים דקים חוצים. חריג: פינה מעוגלת אחת, סביב צילום או כותרת, באותו קו דק.' ],
		[ 'עד הקצה', 'קו מבני ממשיך עד שולי השקף, לא נעצר באמצע.' ],
		[ 'נקודה', '8 פיקסלים, עגולה ומלאה, בכתום או בלבן. בלי טבעת סביבה. היא יושבת על הקו, לא לידו.' ],
		[ 'החלפת צבע', 'פעם אחת בקו, ורק כשיש לה משמעות.' ],
		[ 'צבעים', 'אספלט, אפור, כתום. לבן על צילום כהה.' ],
	], 'bk-rules--2' );
	?>
<?php log_bk_close(); ?>

<?php log_bk_open( '08', 'עיגולים כמו בלוגו', 'bk-circles' ); ?>
	<?php log_bk_head( '08', 'עיגולים כמו בלוגו', 'עיגול הוא קו דק שנסגר: מלא, מקווקו, או מפוצל לארבעה רבעים כמו ה־O של לוג.' ); ?>
	<ul class="bk-circles__kinds">
		<?php foreach ( $circles as [ $kind, $in, $name, $text ] ) : ?>
			<li>
				<?php echo str_ends_with( $in, '.jpg' ) ? log_bk_person( $in, $kind ) : log_circle( $kind, wp_kses( $in, [ 'small' => [] ] ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- built in log_circle() ?>
				<h3><?php echo esc_html( $name ); ?></h3>
				<p><?php echo esc_html( $text ); ?></p>
			</li>
		<?php endforeach; ?>
	</ul>
	<?php
	log_bk_rules( [
		'עובי העיגול כעובי הקו, גם כשהעיגול גדול.',
		'אין עיגול עבה, אין עיגול בגרדיאנט.',
		'אין עיגול על עיגול. חוץ מתמונת אדם בתוך עיגול מפוצל.',
		'עיגול אחד לכל דבר: אדם, מספר או נתון. לא כקישוט.',
	], 'bk-rules--2' );
	?>
<?php log_bk_close(); ?>

<?php log_bk_open( '08', 'מתי מה', 'bk-when' ); ?>
	<?php log_bk_head( '08', 'מתי מה', 'כל רכיב עושה עבודה אחת. אם אי אפשר להגיד מה הוא מסמן, לא שמים אותו.' ); ?>
	<table class="bk-table bk-when__table">
		<thead><tr><th scope="col">רכיב</th><th scope="col">מתי</th><th scope="col">לא</th></tr></thead>
		<tbody>
			<?php foreach ( $when as [ $sample, $name, $use, $not ] ) : ?>
				<tr>
					<th scope="row"><span class="bk-when__sample"><?php echo $sample; // phpcs:ignore WordPress.Security.EscapeOutput -- component markup ?></span><?php echo esc_html( $name ); ?></th>
					<td data-label="מתי"><?php echo esc_html( $use ); ?></td>
					<td data-label="לא"><?php echo esc_html( $not ); ?></td>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>
<?php log_bk_close(); ?>

<?php log_bk_open( '08', 'זכוכית', 'bk-buttons' ); ?>
	<?php log_bk_head( '08', 'זכוכית', 'החומר היחיד בשפה, כמו ב־iOS 26: זכוכית שקופה ולא חלבית. מה שמאחוריה נשאר קריא, רק מתעקם ומתבהר מעט.' ); ?>
	<?php // The site's own buttons (src/styles/buttons.css) and the shared glass (src/styles/glass.css), on the grounds they meet. ?>
	<div class="bk-buttons__stage" aria-hidden="true">
		<div class="bk-buttons__ground bk-buttons__ground--place">
			<?php echo log_bk_photo( 'aerial.jpg', '', 'bk-photo--bleed' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<span class="bk-glass-pin" style="--x: 64%; --y: 34%"><span class="glass bk-glass-chip"><b>323</b> דונם</span><i></i></span>
			<span class="glass glass--dark bk-glass-card"><small>גובה המגדל</small><b>710</b><span>מ' מעל פני הים</span></span>
			<span class="bk-buttons__pair"><span class="btn btn--primary">בואו נדבר</span><span class="btn">לכל הפרויקטים</span></span>
			<p class="bk-cap">על צילום: תווית על המפה, נתון על התמונה, כפתורים.</p>
		</div>
		<div class="bk-buttons__ground bk-buttons__ground--person">
			<?php echo log_bk_photo( 'person-2.jpg', '', 'bk-photo--bleed' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<span class="glass bk-glass-tag"><b>שם פרטי ומשפחה</b><span>מנהלת פרויקט</span></span>
			<p class="bk-cap">תג שם על אדם.</p>
		</div>
		<div class="bk-buttons__ground bk-buttons__ground--day">
			<span class="btn btn--primary">לקריירה בלוג</span>
			<span class="btn">שליחה</span>
			<span class="btn btn--ghost">לכל הפרויקטים</span>
			<p class="bk-cap">על נייר: כתום לפעולה, כהה לטופס, שקוף למעבר.</p>
		</div>
	</div>
	<?php
	log_bk_rules( [
		[ 'גוף', 'שקוף כמעט לגמרי, מטשטש מעט ומעלה את הצבע שמאחור. כתום רק לפעולה ולמה שמתוכנן.' ],
		[ 'שפה', 'קו אור דק, בהיר בפינה העליונה ובפינה שמולה, נעלם בצדדים.' ],
		[ 'אור וצל', 'ברק עדין בתוך הקצה העליון, צל אחד רך מתחת. האור תמיד מלמעלה.' ],
		[ 'מגע', 'בריחוף הזכוכית מתבהרת והאור הולך אחרי העכבר. בלחיצה היא נלחצת פנימה.' ],
	], 'bk-rules--2' );
	?>
<?php log_bk_close(); ?>
