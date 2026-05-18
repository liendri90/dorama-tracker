#!/usr/bin/env php
<?php

declare(strict_types=1)

require_once __DIR__ . '/../vendor/autoload.php';

use DoramaTracker\Core\Database;
use DoramaTracker\Core\Logger;
use DoramaTracker\Core\Config;
use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->load();

$config = Config::getInstance();
$config->load(__DIR__ . '/../config/config.php');

Logger::init($config);

try {
    $db = Database::getInstance();
    $connection = $db->getConnection();

    echo "Starting dramas seeding...\n";

    $checkStmt = $connection->prepare("SELECT COUNT(*) as count FROM dramas");
    $checkStmt->execute();
    $count = $checkStmt->fetch()['count'];

    if ($count > 0) {
        echo "Dramas already exist ({$count} records). Skipping...\n";
        echo "To re-seed, delete records from dramas table first.\n";
        exit(0);
    }

    $dramas = [
        // Корея
        ['title' => 'Урок любви', 'country' => 'Корея', 'country_flag' => 'kr', 'year' => 2022, 'episodes' => 6, 'description' => 'Молодежная драма о первой любви, полная волнения, когда главные герои узнают, что такое семья и общество.'],
        ['title' => 'Урок любви 2', 'country' => 'Корея', 'country_flag' => 'kr', 'year' => 2023, 'episodes' => 10, 'description' => 'Молодежная драма о первой любви, полная волнения, когда главные герои узнают, что такое семья и общество.'],
        ['title' => 'Вилла Пундок: обстоятельства в комнате 304', 'country' => 'Корея', 'country_flag' => 'kr', 'year' => 2022, 'episodes' => 8, 'description' => 'На пороге тридцатилетия Джи Хо Джун, младший сын владельца «Geumnam Group», получает ультиматум от отца, переворачивающий его привычный беззаботный уклад жизни. Парню необходимо выполнить два условия, чтобы пользоваться материальными благами семьи: 1. он должен два года прожить в доме за городом, не имея отцовских денег. 2. добиться результатов в качестве руководителя новой бизнес-команды «Geumnam Group». Хо Джун переезжает на виллу Пундок в номер 304 за пределами Сеула, имея только Феррари. Хозяин дома Со Джэ Юн игнорирует его и относится как к богатенькому сынку без какой-либо общественной пользы. Впоследствии эти двое встречаются в одной компании в качестве руководителя и наемного сотрудника.'],
        ['title' => 'Прежде чем замрет твой взгляд', 'country' => 'Корея', 'country_flag' => 'kr', 'year' => 2020, 'episodes' => 8, 'description' => 'Два старшеклассника дружат с детства, но когда в их школу переводится новенькая, она становится невольным катализатором их романтических отношений.'],
        ['title' => 'Плечо, чтобы поплакаться', 'country' => 'Корея', 'country_flag' => 'kr', 'year' => 2023, 'episodes' => 7, 'description' => 'Даёль слышит, как двое парней дурачатся в кабинете медсестры, и случайно опрокидывает карниз. Когда медсестра входит в кабинет, дьявольски красивый Тэхён говорит ей, что Даёль пытался поцеловать его. Прежде чем Даёль может исправить недоразумение, слух распространится, и его учеба стрельбе из лука оказывается под угрозой. Что ещё хуже, Тэхён не выказывает ни малейшего раскаяния: фактически, он бесстыдно начинает болтаться вокруг Даёля. Вскоре эти двое начинают ходить по тонкой грани между ненавистью и любовью.'],
        ['title' => 'Цветение вишни после зимы', 'country' => 'Корея', 'country_flag' => 'kr', 'year' => 2022, 'episodes' => 8, 'description' => 'Из-за трагических обстоятельств Хэбом уже давно живет в доме Тэсона, но они практически не общаются между собой. Все меняется, когда парни попадают в один старший класс, и Тэсон замечает, что над тихим Хэбомом издеваются его одноклассники. Он удивлен, так как молодой человек никогда ни на что не жаловался, и хочет его защитить. Сближаясь, парни с удивлением начинают замечать, что дружба меняет их характеры. Самостоятельный и иногда грубый Тэсон становится мягче, а молчаливый и добрый Хэбом начинает проявлять решительность.'],
        ['title' => 'Логическая ошибка', 'country' => 'Корея', 'country_flag' => 'kr', 'year' => 2022, 'episodes' => 8, 'description' => 'Специалист по компьютерным наукам Чу СанУ — олицетворение непоколебимого и строго соблюдающего правила человека. Работая над проектом группы гуманитарных наук с бездельниками, которые не прилагают никаких усилий, СанУ разумно решает убрать их имена из финальной презентации. Но он не представлял, насколько сильно увлечется человеком, чьи планы на учебу за границей были сорваны из-за этого проекта. Этот человек — звезда кампуса, которую все знают, Чан ДжэЁн с отделения дизайна. У него есть всё: навыки, идеальная внешность, семья, отношения, за исключением одной большой проблемы — Чу СанУ. Что произойдет, когда инженер и художник, чьи личности подобны маслу и воде, должны работать вместе? Чан ДжэЁн похож на семантическую ошибку в идеальном мире программиста Чу СанУ. Сможет ли СанУ исправить её?'],
        ['title' => 'Джаз для двоих', 'country' => 'Корея', 'country_flag' => 'kr', 'year' => 2024, 'episodes' => 8, 'description' => 'Тхэ И слышит знакомую мелодию, которая заполняет пустые залы и уходит в старую музыкальную комнату. Но когда он открывает дверь, он находит за роялем Се Хона, недавно переведенного ученика. Разочарование падает на землю, и Тхэ И не может контролировать свой гнев. Как посмел Сэ Хон играть песню своего покойного брата? Как он смеет улыбаться? Как он смеет говорить, что любит джаз? «Если я снова увижу, как ты играешь на пианино… Это будет твой конец.» Так начинается его история, непредсказуемая как джаз.'],
        ['title' => 'Тактика парня с мячом', 'country' => 'Корея', 'country_flag' => 'kr', 'year' => 2025, 'episodes' => 8, 'description' => 'После ухода из гимнастики Хан Джи Вон думал, что его самые большие испытания уже позади. Оказывается, выиграть олимпийские медали было легко по сравнению с выживанием в университете в качестве болезненно застенчивой бывшей суперзвезды. Появляется Квон Чон Ю — университетский красавчик, звезда баскетбола и целый новый мир проблем, завернутый в идеальную улыбку. Но как раз когда Джи Вон думает, что разгадал Чон Ю, он обнаруживает удивительно милую сторону под этой холодной внешностью. Сможет ли этот маловероятный дуэт преодолеть свои разногласия и удержать приземление своего зарождающегося романа?'],
        ['title' => 'Зона превосходства любви', 'country' => 'Корея', 'country_flag' => 'kr', 'year' => 2024, 'episodes' => 8, 'description' => 'Однажды 29-летний мужчина оказывается в роли 19-летнего студента, дополнительного персонажа в романе, который писал его сонбэ, и получает задание — сделать Ча Ён Уна счастливым за 300 дней. В случае провала — смерть. Сможет ли он выжить, защитить близких и выполнить свою миссию? На основе вебтуна Ккокку «Зона квестовых отношений».'],
        ['title' => 'Я встретил своего биаса', 'country' => 'Корея', 'country_flag' => 'kr', 'year' => 2025, 'episodes' => 10, 'description' => 'Когда учитель старшей школы На Э Джун пришел на работу, он никак не ожидал столкнуться со своей любимой знаменитостью в коридоре. Но когда его школа становится местом съёмок шоу с Чхве Си Ёлем, его биасом из айдол-группы A-One, именно это и происходит! Как будто этого недостаточно, чтобы довести фаната до сердечного приступа, Си Ёль проявляет интерес к Э Джуну и предлагает ему присоединиться к шоу в качестве своего «соучителя». Отчаянно желая сохранить свою фанатскую жизнь в тайне, Э Джун вынужден проверить свои актёрские способности, и не только перед камерой. Но, чем больше времени он проводит с Си Ёлем, тем сложнее становится поддерживать обман. Не говоря уже о том, что он, возможно, не единственный, кто хранит секреты.'],
        ['title' => 'Тайные отношения', 'country' => 'Корея', 'country_flag' => 'kr', 'year' => 2025, 'episodes' => 8, 'description' => 'Чон Да Он кажется идеальным парнем с красивой внешностью, интеллектом и прошлым, которое включает в себя окончание престижного университета. Он является предметом зависти многих людей. На самом деле его жизнь не так уж и хороша из-за его семьи, которая полагается на него и его родителей, которые находятся в состоянии депрессии. Чон Да Он связывается с тремя мужчинами и оказывается в центре сложных любовных отношений.Чу Сон Хён — коллега Чон Да-Он. Он любит его и старается быть честным, дружелюбным и открытым. Ким Су Хён никогда не переставал любить Чон Да Она, хотя он не видел его долгое время. Шин Чжэ Мин знает Чон Да Она уже давно. Он поддерживал его, бесплатно помогая ему с учебой в старшей школе. Чон Да Он доверяет ему и полагается на него.'],
        ['title' => 'Джун и Джун', 'country' => 'Корея', 'country_flag' => 'kr', 'year' => 2023, 'episodes' => 8, 'description' => 'Жизнь в современном южнокорейском офисе может быть насыщенной! Ли Джун когда-то надеялся стать популярной поп-звездой, но отказался от своей мечты. Теперь этой бывшей звезде-кумиру нужно войти в корпоративный мир. Но, не имея никакого опыта, он вынужден устроиться стажером в косметическую фирму. Здесь он воссоединяется кое с кем из своего прошлого — очень талантливым (и очень кокетливым) человеком по имени Чхве Джун. Чхве Джун дослужился до должности менеджера в компании, а это значит, что он может делегировать работу многострадальным стажерам. Единственным союзником стажеров является Ли Джу Ха, помощница менеджера, которая пытается оградить их от гнева менеджеров. В то время, как рабочая нагрузка начинает накапливаться для Ли Джуна, растет и романтическая напряженность между бывшей поп-звездой и Чхве Джуном. И это не единственный возможный служебный роман — сотрудники Симеон и Сон Хён Джэ тоже начинают чувствовать притяжение.'],
        ['title' => 'Мой тайный вампир', 'country' => 'Корея', 'country_flag' => 'kr', 'year' => 2025, 'episodes' => 8, 'description' => ''],
        ['title' => 'Обычное дело', 'country' => 'Корея', 'country_flag' => 'kr', 'year' => 2025, 'episodes' => 6, 'description' => ''],
        ['title' => 'Хису во втором классе', 'country' => 'Корея', 'country_flag' => 'kr', 'year' => 2025, 'episodes' => 10, 'description' => ''],
        ['title' => 'Цветение персика', 'country' => 'Корея', 'country_flag' => 'kr', 'year' => 2025, 'episodes' => 8, 'description' => ''],
        ['title' => 'Грозовые тучи, проливные дожди', 'country' => 'Корея', 'country_flag' => 'kr', 'year' => 2025, 'episodes' => 8, 'description' => ''],
        ['title' => 'Учебная группа', 'country' => 'Корея', 'country_flag' => 'kr', 'year' => 2025, 'episodes' => 10, 'description' => ''],
        ['title' => 'Золотая ложка', 'country' => 'Корея', 'country_flag' => 'kr', 'year' => 2022, 'episodes' => 16, 'description' => ''],
        ['title' => 'Расцвет молодости', 'country' => 'Корея', 'country_flag' => 'kr', 'year' => 2022, 'episodes' => 16, 'description' => ''],
        ['title' => 'Увидимся в моей 19-й жизни', 'country' => 'Корея', 'country_flag' => 'kr', 'year' => 2023, 'episodes' => 12, 'description' => ''],
        ['title' => 'Пьяный роман', 'country' => 'Корея', 'country_flag' => 'kr', 'year' => 2024, 'episodes' => 12, 'description' => ''],
        ['title' => 'Всё, что мы любили', 'country' => 'Корея', 'country_flag' => 'kr', 'year' => 2023, 'episodes' => 8, 'description' => ''],
        ['title' => 'Восемнадцать', 'country' => 'Корея', 'country_flag' => 'kr', 'year' => 2018, 'episodes' => 24, 'description' => ''],
        ['title' => 'Восемнадцать 2', 'country' => 'Корея', 'country_flag' => 'kr', 'year' => 2019, 'episodes' => 20, 'description' => ''],
        ['title' => 'Теневая красотка', 'country' => 'Корея', 'country_flag' => 'kr', 'year' => 2021, 'episodes' => 13, 'description' => ''],
        ['title' => 'Семья по выбору', 'country' => 'Корея', 'country_flag' => 'kr', 'year' => 2024, 'episodes' => 16, 'description' => ''],
        ['title' => 'Пока ты спишь', 'country' => 'Корея', 'country_flag' => 'kr', 'year' => 2017, 'episodes' => 32, 'description' => ''],
        ['title' => 'Фея-штангистка Ким Бок-чу', 'country' => 'Корея', 'country_flag' => 'kr', 'year' => 2016, 'episodes' => 16, 'description' => ''],
        ['title' => 'Подозрительный партнер', 'country' => 'Корея', 'country_flag' => 'kr', 'year' => 2017, 'episodes' => 40, 'description' => ''],
        ['title' => 'Я ничего не хочу делать', 'country' => 'Корея', 'country_flag' => 'kr', 'year' => 2022, 'episodes' => 12, 'description' => ''],
        ['title' => 'Знаменитость', 'country' => 'Корея', 'country_flag' => 'kr', 'year' => 2023, 'episodes' => 12, 'description' => ''],
        ['title' => 'Что случилось с секретарем Ким?', 'country' => 'Корея', 'country_flag' => 'kr', 'year' => 2018, 'episodes' => 16, 'description' => ''],
        ['title' => 'Параллельные миры', 'country' => 'Корея', 'country_flag' => 'kr', 'year' => 2016, 'episodes' => 17, 'description' => ''],
        ['title' => 'Завтра', 'country' => 'Корея', 'country_flag' => 'kr', 'year' => 2022, 'episodes' => 16, 'description' => ''],
        ['title' => 'Винченцо', 'country' => 'Корея', 'country_flag' => 'kr', 'year' => 2021, 'episodes' => 20, 'description' => ''],
        ['title' => 'Школа 2017', 'country' => 'Корея', 'country_flag' => 'kr', 'year' => 2017, 'episodes' => 16, 'description' => ''],
        ['title' => 'День рождения в печали', 'country' => 'Корея', 'country_flag' => 'kr', 'year' => 2021, 'episodes' => 16, 'description' => ''],
        ['title' => 'Президент девятого класса', 'country' => 'Корея', 'country_flag' => 'kr', 'year' => 2024, 'episodes' => 12, 'description' => ''],
        ['title' => 'Остров', 'country' => 'Корея', 'country_flag' => 'kr', 'year' => 2022, 'episodes' => 12, 'description' => ''],
        ['title' => 'Остров 2', 'country' => 'Корея', 'country_flag' => 'kr', 'year' => 2023, 'episodes' => 5, 'description' => ''],
        ['title' => 'Совпадение ли это?', 'country' => 'Корея', 'country_flag' => 'kr', 'year' => 2024, 'episodes' => 8, 'description' => ''],
        ['title' => 'Необычный адвокат У Ён У', 'country' => 'Корея', 'country_flag' => 'kr', 'year' => 2022, 'episodes' => 16, 'description' => ''],
        ['title' => 'Мир, которого тебе не хватает', 'country' => 'Корея', 'country_flag' => 'kr', 'year' => 2022, 'episodes' => 20, 'description' => ''],
        ['title' => 'Стандартная процедура идеального брака', 'country' => 'Корея', 'country_flag' => 'kr', 'year' => 2023, 'episodes' => 12, 'description' => ''],
        ['title' => 'Милый дом', 'country' => 'Корея', 'country_flag' => 'kr', 'year' => 2024, 'episodes' => 10, 'description' => ''],
        ['title' => 'Милый дом 2', 'country' => 'Корея', 'country_flag' => 'kr', 'year' => 2024, 'episodes' => 8, 'description' => ''],
        ['title' => 'Милый дом 3', 'country' => 'Корея', 'country_flag' => 'kr', 'year' => 2024, 'episodes' => 8, 'description' => ''],
        ['title' => 'Я, гангстер, стал старшеклассником', 'country' => 'Корея', 'country_flag' => 'kr', 'year' => 2024, 'episodes' => 8, 'description' => ''],
        ['title' => 'Снова 18', 'country' => 'Корея', 'country_flag' => 'kr', 'year' => 2020, 'episodes' => 16, 'description' => ''],
        ['title' => 'Король земли', 'country' => 'Корея', 'country_flag' => 'kr', 'year' => 2023, 'episodes' => 16, 'description' => ''],
        ['title' => 'Милый беглец', 'country' => 'Корея', 'country_flag' => 'kr', 'year' => 2024, 'episodes' => 16, 'description' => ''],
        ['title' => 'Хару, которого я встретила случайно', 'country' => 'Корея', 'country_flag' => 'kr', 'year' => 2019, 'episodes' => 16, 'description' => ''],
        ['title' => 'Чудесный мир', 'country' => 'Корея', 'country_flag' => 'kr', 'year' => 2024, 'episodes' => 14, 'description' => ''],
        ['title' => 'Деловое предложение', 'country' => 'Корея', 'country_flag' => 'kr', 'year' => 2022, 'episodes' => 12, 'description' => ''],
        ['title' => 'Парадокс убийцы', 'country' => 'Корея', 'country_flag' => 'kr', 'year' => 2024, 'episodes' => 8, 'description' => ''],
        ['title' => 'Любовная песнь иллюзий', 'country' => 'Корея', 'country_flag' => 'kr', 'year' => 2024, 'episodes' => 16, 'description' => ''],
        ['title' => 'Звук волшебства', 'country' => 'Корея', 'country_flag' => 'kr', 'year' => 2024, 'episodes' => 6, 'description' => ''],
        ['title' => 'Бездна', 'country' => 'Корея', 'country_flag' => 'kr', 'year' => 2019, 'episodes' => 16, 'description' => ''],
        ['title' => 'Слава', 'country' => 'Корея', 'country_flag' => 'kr', 'year' => 2023, 'episodes' => 8, 'description' => ''],
        ['title' => 'Слава 2', 'country' => 'Корея', 'country_flag' => 'kr', 'year' => 2023, 'episodes' => 8, 'description' => ''],
        ['title' => 'История брачного контракта вдовы Пак', 'country' => 'Корея', 'country_flag' => 'kr', 'year' => 2023, 'episodes' => 12, 'description' => ''],
        ['title' => 'Игра смерти', 'country' => 'Корея', 'country_flag' => 'kr', 'year' => 2023, 'episodes' => 8, 'description' => ''],
        ['title' => 'Зеленая весна вдали', 'country' => 'Корея', 'country_flag' => 'kr', 'year' => 2021, 'episodes' => 12, 'description' => ''],
        ['title' => 'Алхимия душ', 'country' => 'Корея', 'country_flag' => 'kr', 'year' => 2022, 'episodes' => 20, 'description' => ''],
        ['title' => 'Алхимия душ: свет и тень', 'country' => 'Корея', 'country_flag' => 'kr', 'year' => 2022, 'episodes' => 10, 'description' => ''],
        ['title' => 'Наступила ночь', 'country' => 'Корея', 'country_flag' => 'kr', 'year' => 2023, 'episodes' => 12, 'description' => ''],
        ['title' => '2521', 'country' => 'Корея', 'country_flag' => 'kr', 'year' => 2022, 'episodes' => 16, 'description' => ''],
        ['title' => 'Месть от третьего лица', 'country' => 'Корея', 'country_flag' => 'kr', 'year' => 2022, 'episodes' => 12, 'description' => ''],
        ['title' => 'В прямом эфире', 'country' => 'Корея', 'country_flag' => 'kr', 'year' => 2020, 'episodes' => 8, 'description' => ''],
        ['title' => 'Слабый герой', 'country' => 'Корея', 'country_flag' => 'kr', 'year' => 2022, 'episodes' => 8, 'description' => ''],
        ['title' => 'Слабый герой 2', 'country' => 'Корея', 'country_flag' => 'kr', 'year' => 2025, 'episodes' => 8, 'description' => ''],
        ['title' => 'Искрящийся арбуз', 'country' => 'Корея', 'country_flag' => 'kr', 'year' => 2022, 'episodes' => 16, 'description' => ''],
        ['title' => 'Время взывает к тебе', 'country' => 'Корея', 'country_flag' => 'kr', 'year' => 2023, 'episodes' => 12, 'description' => ''],
        ['title' => 'Бесполезная ложь', 'country' => 'Корея', 'country_flag' => 'kr', 'year' => 2023, 'episodes' => 16, 'description' => ''],
        ['title' => 'Психометрик', 'country' => 'Корея', 'country_flag' => 'kr', 'year' => 2019, 'episodes' => 16, 'description' => ''],
        ['title' => 'Силачка Кан Нам Сун', 'country' => 'Корея', 'country_flag' => 'kr', 'year' => 2023, 'episodes' => 16, 'description' => ''],
        ['title' => 'Силачка До Бон Сун', 'country' => 'Корея', 'country_flag' => 'kr', 'year' => 2017, 'episodes' => 16, 'description' => ''],
        ['title' => 'Истинная красота', 'country' => 'Корея', 'country_flag' => 'kr', 'year' => 2020, 'episodes' => 16, 'description' => ''],
        // Таиланд
        ['title' => 'Джек и Джокер', 'country' => 'Таиланд', 'country_flag' => 'th', 'year' => 2024, 'episodes' => 12, 'description' => ''],
        ['title' => 'Убийцы сердец', 'country' => 'Таиланд', 'country_flag' => 'th', 'year' => 2024, 'episodes' => 12, 'description' => ''],
        ['title' => 'Только друзья', 'country' => 'Таиланд', 'country_flag' => 'th', 'year' => 2023, 'episodes' => 12, 'description' => ''],
        ['title' => 'Только друзья. Dream On', 'country' => 'Таиланд', 'country_flag' => 'th', 'year' => 2026, 'episodes' => 12, 'description' => ''],
        ['title' => 'Любовь в переводе', 'country' => 'Таиланд', 'country_flag' => 'th', 'year' => 2023, 'episodes' => 8, 'description' => ''],
        ['title' => 'Лакомый кусочек', 'country' => 'Таиланд', 'country_flag' => 'th', 'year' => 2022, 'episodes' => 12, 'description' => ''],
        ['title' => 'Друг по постели', 'country' => 'Таиланд', 'country_flag' => 'th', 'year' => 2023, 'episodes' => 10, 'description' => ''],
        ['title' => 'Любовь витает в воздухе', 'country' => 'Таиланд', 'country_flag' => 'th', 'year' => 2022, 'episodes' => 13, 'description' => ''],
        ['title' => 'Не я', 'country' => 'Таиланд', 'country_flag' => 'th', 'year' => 2021, 'episodes' => 14, 'description' => ''],
        ['title' => 'КиннПорш', 'country' => 'Таиланд', 'country_flag' => 'th', 'year' => 2022, 'episodes' => 14, 'description' => ''],
        ['title' => 'Темно-синий поцелуй', 'country' => 'Таиланд', 'country_flag' => 'th', 'year' => 2019, 'episodes' => 12, 'description' => ''],
        ['title' => 'Теория любви', 'country' => 'Таиланд', 'country_flag' => 'th', 'year' => 2019, 'episodes' => 12, 'description' => ''],
        ['title' => 'Заклятые друзья', 'country' => 'Таиланд', 'country_flag' => 'th', 'year' => 2021, 'episodes' => 12, 'description' => ''],
        ['title' => 'Никогда не отпускай меня', 'country' => 'Таиланд', 'country_flag' => 'th', 'year' => 2022, 'episodes' => 12, 'description' => ''],
        ['title' => 'Между нами', 'country' => 'Таиланд', 'country_flag' => 'th', 'year' => 2022, 'episodes' => 12, 'description' => ''],
        ['title' => 'Мы влюблены', 'country' => 'Таиланд', 'country_flag' => 'th', 'year' => 2024, 'episodes' => 16, 'description' => ''],
        ['title' => 'Океан любви', 'country' => 'Таиланд', 'country_flag' => 'th', 'year' => 2024, 'episodes' => 11, 'description' => ''],
        ['title' => 'Затмение', 'country' => 'Таиланд', 'country_flag' => 'th', 'year' => 2022, 'episodes' => 12, 'description' => ''],
        ['title' => 'Скрытый мотив', 'country' => 'Таиланд', 'country_flag' => 'th', 'year' => 2023, 'episodes' => 12, 'description' => ''],
        ['title' => 'Свадебный план', 'country' => 'Таиланд', 'country_flag' => 'th', 'year' => 2023, 'episodes' => 7, 'description' => ''],
        ['title' => 'Звезда и небо', 'country' => 'Таиланд', 'country_flag' => 'th', 'year' => 2022, 'episodes' => 8, 'description' => ''],
        ['title' => 'Звезда и небо 2', 'country' => 'Таиланд', 'country_flag' => 'th', 'year' => 2022, 'episodes' => 8, 'description' => ''],
        ['title' => 'Клуб "Среда"', 'country' => 'Таиланд', 'country_flag' => 'th', 'year' => 2023, 'episodes' => 12, 'description' => ''],
        ['title' => 'Мой школьный президент', 'country' => 'Таиланд', 'country_flag' => 'th', 'year' => 2022, 'episodes' => 12, 'description' => ''],
        ['title' => 'Лунная курочка', 'country' => 'Таиланд', 'country_flag' => 'th', 'year' => 2023, 'episodes' => 8, 'description' => ''],
        ['title' => 'Лишь мой любимый', 'country' => 'Таиланд', 'country_flag' => 'th', 'year' => 2024, 'episodes' => 12, 'description' => ''],
        ['title' => 'Дала: смерть и цветы', 'country' => 'Таиланд', 'country_flag' => 'th', 'year' => 2025, 'episodes' => 6, 'description' => ''],
        ['title' => 'Битва писателей', 'country' => 'Таиланд', 'country_flag' => 'th', 'year' => 2024, 'episodes' => 12, 'description' => ''],
        ['title' => 'Твое небо', 'country' => 'Таиланд', 'country_flag' => 'th', 'year' => 2024, 'episodes' => 12, 'description' => ''],
        ['title' => 'Рыбка в небе', 'country' => 'Таиланд', 'country_flag' => 'th', 'year' => 2021, 'episodes' => 12, 'description' => ''],
        ['title' => 'Философия хорошего дня', 'country' => 'Таиланд', 'country_flag' => 'th', 'year' => 2024, 'episodes' => 12, 'description' => ''],
        ['title' => 'Идеальные 10 лайнеров', 'country' => 'Таиланд', 'country_flag' => 'th', 'year' => 2024, 'episodes' => 30, 'description' => ''],
        ['title' => 'Лучшая форма', 'country' => 'Таиланд', 'country_flag' => 'th', 'year' => 2025, 'episodes' => 11, 'description' => ''],
        ['title' => 'Век любви', 'country' => 'Таиланд', 'country_flag' => 'th', 'year' => 2024, 'episodes' => 10, 'description' => ''],
        ['title' => 'Обучение моего врага', 'country' => 'Таиланд', 'country_flag' => 'th', 'year' => 2026, 'episodes' => 50, 'description' => ''],
        ['title' => 'Последние сумерки', 'country' => 'Таиланд', 'country_flag' => 'th', 'year' => 2023, 'episodes' => 12, 'description' => ''],
        ['title' => 'Парень из параллельного мира', 'country' => 'Таиланд', 'country_flag' => 'th', 'year' => 2025, 'episodes' => 10, 'description' => ''],
        ['title' => 'Boys in Love', 'country' => 'Таиланд', 'country_flag' => 'th', 'year' => 2025, 'episodes' => 12, 'description' => ''],
        ['title' => 'Ай запал на Ная', 'country' => 'Таиланд', 'country_flag' => 'th', 'year' => 2022, 'episodes' => 12, 'description' => ''],
        ['title' => 'Любовная механика', 'country' => 'Таиланд', 'country_flag' => 'th', 'year' => 2022, 'episodes' => 10, 'description' => ''],
        ['title' => 'Мой милый бандит', 'country' => 'Таиланд', 'country_flag' => 'th', 'year' => 2023, 'episodes' => 8, 'description' => ''],
        ['title' => 'Отскок', 'country' => 'Таиланд', 'country_flag' => 'th', 'year' => 2024, 'episodes' => 12, 'description' => ''],
        ['title' => 'Мой упрямый', 'country' => 'Таиланд', 'country_flag' => 'th', 'year' => 2025, 'episodes' => 12, 'description' => ''],
        ['title' => 'Навсегда ты', 'country' => 'Таиланд', 'country_flag' => 'th', 'year' => 2024, 'episodes' => 19, 'description' => ''],
        ['title' => 'Навсегда ты 2', 'country' => 'Таиланд', 'country_flag' => 'th', 'year' => 2025, 'episodes' => 24, 'description' => ''],
        ['title' => 'Лучшая история', 'country' => 'Таиланд', 'country_flag' => 'th', 'year' => 2021, 'episodes' => 3, 'description' => ''],
        ['title' => 'Синдром любви', 'country' => 'Таиланд', 'country_flag' => 'th', 'year' => 2023, 'episodes' => 12, 'description' => ''],
        ['title' => 'Мирная недвижимость', 'country' => 'Таиланд', 'country_flag' => 'th', 'year' => 2024, 'episodes' => 12, 'description' => ''],
        ['title' => 'Тхэмпо', 'country' => 'Таиланд', 'country_flag' => 'th', 'year' => 2024, 'episodes' => 13, 'description' => ''],
        ['title' => 'Заклятые друзья старшей школы', 'country' => 'Таиланд', 'country_flag' => 'th', 'year' => 2024, 'episodes' => 16, 'description' => ''],
        ['title' => 'Любовь старичка', 'country' => 'Таиланд', 'country_flag' => 'th', 'year' => 2025, 'episodes' => 12, 'description' => ''],
        ['title' => 'Летняя ночь', 'country' => 'Таиланд', 'country_flag' => 'th', 'year' => 2024, 'episodes' => 10, 'description' => ''],
        ['title' => 'Солнечный', 'country' => 'Таиланд', 'country_flag' => 'th', 'year' => 2025, 'episodes' => 10, 'description' => ''],
        ['title' => 'Наоборот', 'country' => 'Таиланд', 'country_flag' => 'th', 'year' => 2022, 'episodes' => 12, 'description' => ''],
        ['title' => 'Два мира, одно сердце', 'country' => 'Таиланд', 'country_flag' => 'th', 'year' => 2024, 'episodes' => 10, 'description' => ''],
        ['title' => 'Кхемджира', 'country' => 'Таиланд', 'country_flag' => 'th', 'year' => 2025, 'episodes' => 12, 'description' => ''],
        ['title' => 'Злая игра', 'country' => 'Таиланд', 'country_flag' => 'th', 'year' => 2025, 'episodes' => 10, 'description' => ''],
        ['title' => 'Ревамп', 'country' => 'Таиланд', 'country_flag' => 'th', 'year' => 2025, 'episodes' => 10, 'description' => ''],
        ['title' => 'Я и кто', 'country' => 'Таиланд', 'country_flag' => 'th', 'year' => 2025, 'episodes' => 10, 'description' => ''],
        ['title' => 'Монстр по соседству', 'country' => 'Таиланд', 'country_flag' => 'th', 'year' => 2024, 'episodes' => 12, 'description' => ''],
        ['title' => 'Мой доктор', 'country' => 'Таиланд', 'country_flag' => 'th', 'year' => 2025, 'episodes' => 10, 'description' => ''],
        ['title' => 'Богиня благославит тебя от смерти', 'country' => 'Таиланд', 'country_flag' => 'th', 'year' => 2025, 'episodes' => 13, 'description' => ''],
        ['title' => 'Я и Ти', 'country' => 'Таиланд', 'country_flag' => 'th', 'year' => 2025, 'episodes' => 10, 'description' => ''],
        ['title' => 'Столкнуться лбами', 'country' => 'Таиланд', 'country_flag' => 'th', 'year' => 2025, 'episodes' => 12, 'description' => ''],
        ['title' => 'Будь моей суперзвездой', 'country' => 'Таиланд', 'country_flag' => 'th', 'year' => 2023, 'episodes' => 12, 'description' => ''],
        ['title' => 'Любовь никогда не угаснет', 'country' => 'Таиланд', 'country_flag' => 'th', 'year' => 2025, 'episodes' => 13, 'description' => ''],
        ['title' => 'Мое волшебное пророчество', 'country' => 'Таиланд', 'country_flag' => 'th', 'year' => 2025, 'episodes' => 10, 'description' => ''],
        ['title' => 'Muteluv', 'country' => 'Таиланд', 'country_flag' => 'th', 'year' => 2025, 'episodes' => 28, 'description' => ''],
        ['title' => 'Синдром выгорания', 'country' => 'Таиланд', 'country_flag' => 'th', 'year' => 2025, 'episodes' => 10, 'description' => ''],
        ['title' => 'Дуанг с тобой', 'country' => 'Таиланд', 'country_flag' => 'th', 'year' => 2026, 'episodes' => 12, 'description' => ''],
        ['title' => 'Осмелишься ли ты умереть?', 'country' => 'Таиланд', 'country_flag' => 'th', 'year' => 2025, 'episodes' => 10, 'description' => ''],
        ['title' => 'Мой романтический аферист', 'country' => 'Таиланд', 'country_flag' => 'th', 'year' => 2026, 'episodes' => 12, 'description' => ''],
        ['title' => 'Посредник в любви', 'country' => 'Таиланд', 'country_flag' => 'th', 'year' => 2023, 'episodes' => 8, 'description' => ''],
        ['title' => 'Продолжение следует', 'country' => 'Таиланд', 'country_flag' => 'th', 'year' => 2024, 'episodes' => 8, 'description' => ''],
        ['title' => 'Тайно влюблен в тебя', 'country' => 'Таиланд', 'country_flag' => 'th', 'year' => 2022, 'episodes' => 14, 'description' => ''],
        ['title' => 'Гелевые мальчики', 'country' => 'Таиланд', 'country_flag' => 'th', 'year' => 2025, 'episodes' => 7, 'description' => ''],
        ['title' => 'Мертвый друг навсегда', 'country' => 'Таиланд', 'country_flag' => 'th', 'year' => 2023, 'episodes' => 12, 'description' => ''],
        ['title' => 'Вчера', 'country' => 'Таиланд', 'country_flag' => 'th', 'year' => 2026, 'episodes' => 10, 'description' => ''],
        ['title' => 'Исчезающая первая любовь', 'country' => 'Таиланд', 'country_flag' => 'th', 'year' => 2024, 'episodes' => 12, 'description' => ''],
        // Япония
        ['title' => 'Мой личный метеоролог', 'country' => 'Япония', 'country_flag' => 'jp', 'year' => 2023, 'episodes' => 8, 'description' => ''],
        ['title' => 'Янтарный парадокс', 'country' => 'Япония', 'country_flag' => 'jp', 'year' => 2022, 'episodes' => 8, 'description' => ''],
        ['title' => 'Путешествие к твоему убийству', 'country' => 'Япония', 'country_flag' => 'jp', 'year' => 2025, 'episodes' => 6, 'description' => ''],
        ['title' => 'Любовная болезнь Элли', 'country' => 'Япония', 'country_flag' => 'jp', 'year' => 2024, 'episodes' => 1, 'description' => ''],
        ['title' => 'Сладкий лимонад', 'country' => 'Япония', 'country_flag' => 'jp', 'year' => 2021, 'episodes' => 12, 'description' => ''],
        ['title' => 'Глаза любят тебя', 'country' => 'Япония', 'country_flag' => 'jp', 'year' => 2024, 'episodes' => 10, 'description' => ''],
        ['title' => 'Наш тайный дневник', 'country' => 'Япония', 'country_flag' => 'jp', 'year' => 2023, 'episodes' => 1, 'description' => ''],
        ['title' => 'Алиса в пограничье', 'country' => 'Япония', 'country_flag' => 'jp', 'year' => 2020, 'episodes' => 8, 'description' => ''],
        ['title' => 'Алиса в пограничье 2', 'country' => 'Япония', 'country_flag' => 'jp', 'year' => 2022, 'episodes' => 8, 'description' => ''],
        ['title' => 'Алиса в пограничье 3', 'country' => 'Япония', 'country_flag' => 'jp', 'year' => 2025, 'episodes' => 6, 'description' => ''],
        // Китай
        ['title' => 'Отомщенная любовь', 'country' => 'Китай', 'country_flag' => 'cn', 'year' => 2025, 'episodes' => 24, 'description' => ''],
        ['title' => 'Желание', 'country' => 'Китай', 'country_flag' => 'cn', 'year' => 2025, 'episodes' => 16, 'description' => ''],
        ['title' => 'К моему берегу', 'country' => 'Китай', 'country_flag' => 'cn', 'year' => 2025, 'episodes' => 15, 'description' => ''],
        ['title' => 'Любовь после зависимости', 'country' => 'Китай', 'country_flag' => 'cn', 'year' => 2026, 'episodes' => 12, 'description' => ''],
        ['title' => 'День защиты детей', 'country' => 'Китай', 'country_flag' => 'cn', 'year' => 2026, 'episodes' => 9, 'description' => ''],
        ['title' => 'Другая принцесса', 'country' => 'Китай', 'country_flag' => 'cn', 'year' => 2024, 'episodes' => 36, 'description' => ''],
        ['title' => 'Город маньхуа', 'country' => 'Китай', 'country_flag' => 'cn', 'year' => 2025, 'episodes' => 22, 'description' => ''],
        ['title' => 'Роман маленького леса', 'country' => 'Китай', 'country_flag' => 'cn', 'year' => 2022, 'episodes' => 35, 'description' => ''],
        ['title' => 'Лунный свет', 'country' => 'Китай', 'country_flag' => 'cn', 'year' => 2021, 'episodes' => 16, 'description' => ''],
        ['title' => 'Млечный путь среди вечной ночи', 'country' => 'Китай', 'country_flag' => 'cn', 'year' => 2024, 'episodes' => 32, 'description' => ''],
        ['title' => 'Роман тигра и розы', 'country' => 'Китай', 'country_flag' => 'cn', 'year' => 2020, 'episodes' => 24, 'description' => ''],
        ['title' => 'Край тени', 'country' => 'Китай', 'country_flag' => 'cn', 'year' => 2025, 'episodes' => 1, 'description' => ''],
        ['title' => 'Лечу тебе навстречу', 'country' => 'Китай', 'country_flag' => 'cn', 'year' => 2023, 'episodes' => 24, 'description' => ''],
        ['title' => 'Вверх по течению', 'country' => 'Китай', 'country_flag' => 'cn', 'year' => 2021, 'episodes' => 36, 'description' => ''],
        ['title' => 'Сказка для тебя', 'country' => 'Китай', 'country_flag' => 'cn', 'year' => 2023, 'episodes' => 24, 'description' => ''],
        ['title' => 'Во имя семьи', 'country' => 'Китай', 'country_flag' => 'cn', 'year' => 2020, 'episodes' => 46, 'description' => ''],
        ['title' => 'Ты - мое желание', 'country' => 'Китай', 'country_flag' => 'cn', 'year' => 2023, 'episodes' => 30, 'description' => ''],
        ['title' => 'Влюбиться', 'country' => 'Китай', 'country_flag' => 'cn', 'year' => 2024, 'episodes' => 24, 'description' => ''],
        ['title' => 'Скрытая любовь', 'country' => 'Китай', 'country_flag' => 'cn', 'year' => 2023, 'episodes' => 25, 'description' => ''],
        ['title' => 'Назад в 17 лет', 'country' => 'Китай', 'country_flag' => 'cn', 'year' => 2023, 'episodes' => 25, 'description' => ''],
        ['title' => 'Сошедшая с рельсов', 'country' => 'Китай', 'country_flag' => 'cn', 'year' => 2023, 'episodes' => 30, 'description' => ''],
        ['title' => 'Влюбиться в твою улыбку', 'country' => 'Китай', 'country_flag' => 'cn', 'year' => 2021, 'episodes' => 31, 'description' => ''],
        ['title' => 'Мой парень-злодей', 'country' => 'Китай', 'country_flag' => 'cn', 'year' => 2022, 'episodes' => 24, 'description' => ''],
        ['title' => 'Атакуя твое сердце', 'country' => 'Китай', 'country_flag' => 'cn', 'year' => 2019, 'episodes' => 35, 'description' => ''],
        ['title' => 'Милашка программист', 'country' => 'Китай', 'country_flag' => 'cn', 'year' => 2021, 'episodes' => 30, 'description' => ''],
        // Тайвань
        ['title' => 'Секретные отношения', 'country' => 'Тайвань', 'country_flag' => 'tw', 'year' => 2025, 'episodes' => 10, 'description' => ''],
        ['title' => 'Плюс и минус', 'country' => 'Тайвань', 'country_flag' => 'tw', 'year' => 2022, 'episodes' => 12, 'description' => ''],
        ['title' => 'Обещание души', 'country' => 'Тайвань', 'country_flag' => 'tw', 'year' => 2025, 'episodes' => 12, 'description' => ''],
    ];

    $insertSql = "INSERT INTO dramas (title, country, country_flag, poster, description, year, episodes) 
                  VALUES (:title, :country, :country_flag, :poster, :description, :year, :episodes)";
    $stmt = $connection->prepare($insertSql);

    $count = 0;
    foreach ($dramas as $drama) {
        try {
            $stmt->execute([
                'title' => $drama['title'],
                'country' => $drama['country'],
                'country_flag' => $drama['country_flag'],
                'poster' => null,
                'description' => $drama['description'],
                'year' => $drama['year'],
                'episodes' => $drama['episodes']
            ]);
            $count++;
            echo "Added: {$drama['title']}\n";
        } catch (PDOException $e) {
            if (strpos($e->getMessage(), 'UNIQUE') === false) {
                echo "Error adding {$drama['title']}: " . $e->getMessage() . "\n";
            }
        }
    }

    echo "\nSeeding completed! Added {$count} dramas.\n";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    exit(1);
}