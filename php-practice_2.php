<?php
/* ------------------------ Q1 tic-tac問題 ------------------------ */
/*
1から100までの数字について以下の条件に沿って表示してください。

条件
1から100までの数字について処理を実行する。
4の倍数のときは tic を出力。
5の倍数のときは tac を出力。
4の倍数かつ5の倍数のときは tic-tac を出力。
上記以外の数のときはそのままその数字を出力する。
出力結果が以下の通り縦に並ぶようにしてください。
*/

/*
[ask]

if文の条件を書く順番について

「4の倍数かつ5の倍数である時」を最初の条件にした理由ってありますかね？
*/

// 特に意図はなし。多分寝ぼけていた

for ($i = 1 ; $i <= 100;$i++){
  $text = $i;
  if($i % 4 == 0){
    $text = 'tic';
  }
  elseif($i % 5 == 0){
    $text = 'tac';
  }
  elseif($i % 4 == 0 && $i % 5 == 0){
    $text = 'tic-tac';
  }      
  echo $text.'
';
}

/* ------------------------ Q2 多次元連想配列 ------------------------ */
$personalInfos = [
    [
        'name' => 'Aさん',
        'mail' => 'aaa@mail.com',
        'tel'  => '09011112222'
    ],
    [
        'name' => 'Bさん',
        'mail' => 'bbb@mail.com',
        'tel'  => '08033334444'
    ],
    [
        'name' => 'Cさん',
        'mail' => 'ccc@mail.com',
        'tel'  => '09055556666'
    ],
];

/* ------------------------ Q2_問題1 ------------------------ */
/*
上記の配列を用いて下記のように表示してください。
Bさんの電話番号は08033334444です。
*/
echo $personalInfos[1]['name'].'の電話番号は'.$personalInfos[1]['tel'].'です';


/* ------------------------ Q_2問題2 ------------------------ */
/*
foreachを用いて下記のように表示してください。(数字が1から始まっていることに注意しましょう)

出力結果
1番目のAさんのメールアドレスはaaa@mail.comで、電話番号は09011112222です。
2番目のBさんのメールアドレスはbbb@mail.comで、電話番号は08033334444です。
3番目のCさんのメールアドレスはccc@mail.comで、電話番号は09055556666です。
*/
foreach ($personalInfos as $key => $value){
    $num = $key + 1;
    echo $num.'番目の'.$value['name'].'のメールアドレスは'.$value['mail'].'です。
';
}

/* ------------------------ Q_2問題3 ------------------------ */
$ageList = [25, 30, 18];
/*
上記の$ageListを使用して、$personalinfosに age というKeyに対して$ageListのそれぞれの年齢をValueとして追加してください。その際は、foreachを使用してください。
追加ができたらvar_dumpを使用して配列の中身を確認してください。下記のようになっていたらOKです。
*/
$ageList = [25, 30, 18];

foreach($personalInfos as $key => $value){
    $personalInfos[$key]['age'] = $ageList[$key];
}

var_dump($personalInfos);


/* ------------------------ Q3 オブジェクト-1 ------------------------ */
/*
以下のクラスのプロパティを使って、条件に一致するような文章を表示してください。
*/
class Student
{
    public $studentId;
    public $studentName;

    public function __construct($id, $name)
    {
        $this->studentId = $id;
        $this->studentName = $name;
    }

    public function attend()
    {
        echo '授業に出席しました。';
    }
}

/*
条件
studentIdプロパティは正の整数を設定してください。
nameプロパティは任意の値を設定してください。
*/
$student = new Student(120,'山田');
echo '学生番号'.$student->studentId.'番の生徒の名前は'.$student->studentName.'です。';

/* ------------------------ Q4 オブジェクト-2 ------------------------ */
/*
attendメソッドの処理を書き換えて、条件に沿った内容を表示してください。
attendメソッド以外は書き換えないでください。
出力例
山田はPHPの授業に参加しました。学籍番号：120
*/
class Student
{
    public $studentId;
    public $studentName;

    public function __construct($id, $name)
    {
        $this->studentId = $id;
        $this->studentName = $name;
    }

    public function attend($subject)
    {
        echo $this->studentName.'は'.$subject.'の授業に参加しました。学籍番号'.$this->studentId;
    }
}

$yamada = new Student(120, '山田');
$yamada->attend('PHP');


/* ------------------------ Q5 定義済みクラス ------------------------ */
/* ------------------------ Q5_問題1 ------------------------*/
/*
1ヶ月前の日付を表すDateTimeインスタンスを作成し、出力結果と同じフォーマットで出力しましょう。

出力結果(2021年3月2日の場合)
2021-02-02
*/

/*
練習問題2 Q5-1

こちらの2行は、1行で書くことができます！
*/
$date = new DateTime();
echo $date->modify('-1 months')->format('Y-m-d');

/* ------------------------ Q5_問題2 ------------------------ */
/*
今日の日付と1992年4月25日との日付の差を計算して、総日数を出力しましょう。
*/

/*
[nits]
Q5-2もQ5-1と同様、メソッドチェーンで書いてみてください！
*/
$date = new DateTime();
$oldDate = new DateTime('1992-04-25');

echo 'あの日から'.$oldDate->diff($date)->days.'日が経過した';


?>