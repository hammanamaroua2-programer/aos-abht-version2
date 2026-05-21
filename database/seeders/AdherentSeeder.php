<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Adherent;
use Illuminate\Support\Facades\Hash;

class AdherentSeeder extends Seeder
{
    public function run(): void
    {
        $adherents = [
            ['matricule'=>'736940','nom'=>'EL AAZMI EL HASSANE','prenom'=>'HASSANE','grade'=>'ADJOINT 1ER GRADE','cin'=>'A000000','telephone'=>'0000000000'],
            ['matricule'=>'775608','nom'=>'BEKAI','prenom'=>'JAMILA','grade'=>'ADJOINT 1ER GRADE','cin'=>'A000000','telephone'=>'0666567469'],
            ['matricule'=>'1452626','nom'=>'ID AHMED MOHAMED','prenom'=>'MOHAMED','grade'=>'ADJOINT 1ER GRADE','cin'=>'A000000','telephone'=>'0000000000'],
            ['matricule'=>'1559496','nom'=>'ELOUAZNAMI ABDERRAHIM','prenom'=>'ABDERRAHIM','grade'=>'ADJOINT 1ER GRADE','cin'=>'A000000','telephone'=>'0639299937'],
            ['matricule'=>'1559503','nom'=>'MOUSSAID ABDENBI','prenom'=>'ABDENBI','grade'=>'ADJOINT 1ER GRADE','cin'=>'A000000','telephone'=>'0000000000'],
            ['matricule'=>'1232135','nom'=>'AIT LHOUSSINE HASSANE','prenom'=>'HASSANE','grade'=>'ADJOINT 1ER GRADE','cin'=>'A000000','telephone'=>'0000000000'],
            ['matricule'=>'1232175','nom'=>'BOUTASSA ABDERRAZZAK','prenom'=>'ABDERRAZZAK','grade'=>'ADJOINT 1ER GRADE','cin'=>'A000000','telephone'=>'0630178013'],
            ['matricule'=>'1232193','nom'=>'EL HABBACHE ABERRAZIK','prenom'=>'ABERRAZIK','grade'=>'ADJOINT 1ER GRADE','cin'=>'A000000','telephone'=>'0639299946'],
            ['matricule'=>'1354787','nom'=>'BARTANE ABDELLAH','prenom'=>'ABDELLAH','grade'=>'ADJOINT 1ER GRADE','cin'=>'A000000','telephone'=>'0000000000'],
            ['matricule'=>'1354930','nom'=>'AIT BRAHIM BOUJEMAA','prenom'=>'BOUJEMAA','grade'=>'ADJOINT 1ER GRADE','cin'=>'A000000','telephone'=>'0000000000'],
            ['matricule'=>'1354932','nom'=>'FAQYR MOHAMED','prenom'=>'MOHAMED','grade'=>'ADJOINT 1ER GRADE','cin'=>'A000000','telephone'=>'0000000000'],
            ['matricule'=>'1354933','nom'=>'IKYNE SAID','prenom'=>'SAID','grade'=>'ADJOINT 1ER GRADE','cin'=>'A000000','telephone'=>'0000000000'],
            ['matricule'=>'1354940','nom'=>'TAJABRIT ABDELLATIF','prenom'=>'ABDELLATIF','grade'=>'ADJOINT 1ER GRADE','cin'=>'A000000','telephone'=>'0000000000'],
            ['matricule'=>'1452622','nom'=>'EL KAITAR RACHID','prenom'=>'RACHID','grade'=>'ADJOINT 1ER GRADE','cin'=>'A000000','telephone'=>'0000000000'],
            ['matricule'=>'1004648','nom'=>'BAMRIM BOUAZZA','prenom'=>'BOUAZZA','grade'=>'TECH 2EME GRADE','cin'=>'A000000','telephone'=>'0663210809'],
            ['matricule'=>'1452664','nom'=>'SADER LATIFA','prenom'=>'LATIFA','grade'=>'TECH 2EME GRADE','cin'=>'A469746','telephone'=>'0641069565'],
            ['matricule'=>'1599818','nom'=>'HAMANE LAHCEN','prenom'=>'LAHCEN','grade'=>'TECH 2EME GRADE','cin'=>'EE361108','telephone'=>'0677975767'],
            ['matricule'=>'1782370','nom'=>'ABOUMEHDI ISHRAQ','prenom'=>'ISHRAQ','grade'=>'TECH 2EME GRADE','cin'=>'EA152015','telephone'=>'0696200249'],
            ['matricule'=>'1782373','nom'=>'ER-RAFIY HICHAM','prenom'=>'HICHAM','grade'=>'TECH 2EME GRADE','cin'=>'A000000','telephone'=>'0639328841'],
            ['matricule'=>'1970759','nom'=>'MOHAMED RIDA HABBACH','prenom'=>'RIDA','grade'=>'TECH 2EME GRADE','cin'=>'A000000','telephone'=>'0662504893'],
            ['matricule'=>'1452748','nom'=>'AOUFI HIND','prenom'=>'HIND','grade'=>'TECH 2EME GRADE','cin'=>'A000000','telephone'=>'0661368701'],
            ['matricule'=>'1970761','nom'=>'JIHAD AIT JITY','prenom'=>'JIHAD','grade'=>'TECH 2EME GRADE','cin'=>'Y369847','telephone'=>'Y369847'],
            ['matricule'=>'1970760','nom'=>'MERIEM EL COURD','prenom'=>'MERIEM','grade'=>'TECH 3EME GRADE','cin'=>'EE464290','telephone'=>'EE464290'],
            ['matricule'=>'2072929','nom'=>'ELHADGUI ANASS','prenom'=>'ANASS','grade'=>'TECH 3EME GRADE','cin'=>'EE820302','telephone'=>'0679166679'],
            ['matricule'=>'2145207','nom'=>'JEDATA ABDERRAHIM','prenom'=>'ABDERRAHIM','grade'=>'TECH 3EME GRADE','cin'=>'A000000','telephone'=>'0662504892'],
            ['matricule'=>'2310489','nom'=>'AHERFOUCH MOHAMED','prenom'=>'MOHAMED','grade'=>'TECH 3EME GRADE','cin'=>'A000000','telephone'=>'0639299940'],
            ['matricule'=>'2310490','nom'=>'ELMAHIR FATIMA ZAHRA','prenom'=>'FATIMA','grade'=>'TECH 3EME GRADE','cin'=>'EE932622','telephone'=>'0639299922'],
            ['matricule'=>'2170490','nom'=>'HAMZA MORID','prenom'=>'HAMZA','grade'=>'TECH 3EME GRADE','cin'=>'A000000','telephone'=>'0670013706'],
            ['matricule'=>'2387307','nom'=>'DAMHARI ABDELKARIM','prenom'=>'ABDELKARIM','grade'=>'TECH 3EME GRADE','cin'=>'EE627163','telephone'=>'EE627163'],
            ['matricule'=>'2387308','nom'=>'MOUMOUD AHMED','prenom'=>'AHMED','grade'=>'TECH 3EME GRADE','cin'=>'ID100358','telephone'=>'0682689243'],
            ['matricule'=>'2387306','nom'=>'EL MOUTAOUAKEL MERIEM','prenom'=>'MERIEM','grade'=>'TECH 3EME GRADE','cin'=>'EA226915','telephone'=>'EA226915'],
            ['matricule'=>'2348314','nom'=>'AIT LAKBIR RABIA','prenom'=>'RABIA','grade'=>'TECH 3EME GRADE','cin'=>'EE246045','telephone'=>'0660797069'],
            ['matricule'=>'2387305','nom'=>'OUASSA LAHOUCINE','prenom'=>'LAHOUCINE','grade'=>'TECH 3EME GRADE','cin'=>'A000000','telephone'=>'0000000000'],



    ['matricule'=>'1232146','nom'=>'LACHGUER ABDERRAHIM','prenom'=>'ABDERRAHIM','grade'=>'ADMIN 1ER GRADE','cin'=>'A000000','telephone'=>'0661642186'],
    ['matricule'=>'1662680','nom'=>'RACHIDI SAID','prenom'=>'SAID','grade'=>'ADMIN 1ER GRADE','cin'=>'A000000','telephone'=>'0662156026'],
    ['matricule'=>'1662682','nom'=>'DAOUDI LOUBNA','prenom'=>'LOUBNA','grade'=>'ADMIN 1ER GRADE','cin'=>'I485832','telephone'=>'0662156038'],
    ['matricule'=>'1662683','nom'=>'MEHDI SANAA','prenom'=>'SANAA','grade'=>'ADMIN 1ER GRADE','cin'=>'A000000','telephone'=>'0000000000'],
    ['matricule'=>'1452716','nom'=>'BELHAITE ADIL','prenom'=>'ADIL','grade'=>'ADMIN 1ER GRADE','cin'=>'A000000','telephone'=>'0661637189'],
    ['matricule'=>'1662678','nom'=>'EL GADIYA SAID','prenom'=>'SAID','grade'=>'ADMIN 1ER GRADE','cin'=>'A000000','telephone'=>'0642997924'],
    ['matricule'=>'1662679','nom'=>'BENADDI RABIA','prenom'=>'RABIA','grade'=>'ADMIN 1ER GRADE','cin'=>'A000000','telephone'=>'0639299936'],
    ['matricule'=>'1962195','nom'=>'SOUHAIL EL ADNANI','prenom'=>'SOUHAIL','grade'=>'ADMIN 1ER GRADE','cin'=>'A000000','telephone'=>'0678581530'],
    ['matricule'=>'1970758','nom'=>'MOHAMED RAHDOU','prenom'=>'MOHAMED','grade'=>'ADMIN 1ER GRADE','cin'=>'A000000','telephone'=>'0610011501'],
    ['matricule'=>'2145205','nom'=>'FECHTANE WALID','prenom'=>'WALID','grade'=>'ADMIN 1ER GRADE','cin'=>'A000000','telephone'=>'0000000000'],
    ['matricule'=>'2032202','nom'=>'YACINE BOUGARNE','prenom'=>'YACINE','grade'=>'ADMIN 1ER GRADE','cin'=>'A000000','telephone'=>'0662504900'],
    ['matricule'=>'1773435','nom'=>'RAJI ILAH ASMA','prenom'=>'ASMA','grade'=>'ING GRADE PRINCIPAL','cin'=>'A000000','telephone'=>'0608077527'],
    ['matricule'=>'1782371','nom'=>'QACHAR MOHAMMED','prenom'=>'MOHAMMED','grade'=>'ING GRADE PRINCIPAL','cin'=>'A000000','telephone'=>'0000000000'],
    ['matricule'=>'1782372','nom'=>'SAOUABE TARIK','prenom'=>'TARIK','grade'=>'ING GRADE PRINCIPAL','cin'=>'A000000','telephone'=>'0661916844'],
    ['matricule'=>'1828061','nom'=>'BOUCHKARA ASMA','prenom'=>'ASMA','grade'=>'ING GRADE PRINCIPAL','cin'=>'A000000','telephone'=>'0666590565'],
    ['matricule'=>'1843998','nom'=>'BETTAHI ISMAIL','prenom'=>'ISMAIL','grade'=>'ING GRADE PRINCIPAL','cin'=>'CD326491','telephone'=>'0624728643'],
    ['matricule'=>'1970757','nom'=>'CHOUKRI FATIHA','prenom'=>'FATIHA','grade'=>'ING GRADE PRINCIPAL','cin'=>'A000000','telephone'=>'0613335862'],
    ['matricule'=>'2032199','nom'=>'INTISSAR ABOUNKI','prenom'=>'INTISSAR','grade'=>'ING GRADE PRINCIPAL','cin'=>'A000000','telephone'=>'0601047083'],
    ['matricule'=>'2176947','nom'=>'BAGARROU YOUNES','prenom'=>'YOUNES','grade'=>'ING PREMIER GRADE','cin'=>'A000000','telephone'=>'0670010953'],
    ['matricule'=>'2252503','nom'=>'EL KHALQI CHARAF','prenom'=>'CHARAF','grade'=>'ING PREMIER GRADE','cin'=>'Y399224','telephone'=>'0662504901'],
    ['matricule'=>'2348315','nom'=>'ELHAIMAR LEILA','prenom'=>'LEILA','grade'=>'ING PREMIER GRADE','cin'=>'A000000','telephone'=>'0639299930'],
    ['matricule'=>'79330','nom'=>'BELGUED HICHAM','prenom'=>'HICHAM','grade'=>'INGR EN CHEF GP','cin'=>'A000000','telephone'=>'0000000000'],
    ['matricule'=>'890926','nom'=>'CHTIOUI MOHAMMED','prenom'=>'MOHAMMED','grade'=>'INGR EN CHEF GP','cin'=>'A000000','telephone'=>'0000000000'],
    ['matricule'=>'1004334','nom'=>'KABLY FOUAD','prenom'=>'FOUAD','grade'=>'INGR EN CHEF GP','cin'=>'A000000','telephone'=>'0000000000'],
    ['matricule'=>'1599730','nom'=>'NAJAR INSAF','prenom'=>'INSAF','grade'=>'INGR EN CHEF GP','cin'=>'A000000','telephone'=>'0666131417'],
    ['matricule'=>'384175','nom'=>'EL KIHAL SAID','prenom'=>'SAID','grade'=>'TECH 1ER GRADE','cin'=>'A000000','telephone'=>'0000000000'],
    ['matricule'=>'736853','nom'=>'AIT LAHMADI ABDELFETTAH','prenom'=>'ABDELFETTAH','grade'=>'TECH 1ER GRADE','cin'=>'A000000','telephone'=>'0000000000'],
    ['matricule'=>'737234','nom'=>'AIT BRAHIM OMAR','prenom'=>'OMAR','grade'=>'TECH 1ER GRADE','cin'=>'A000000','telephone'=>'0662091947'],
    ['matricule'=>'1004561','nom'=>'AKEDIM BOUBAKER','prenom'=>'BOUBAKER','grade'=>'TECH 1ER GRADE','cin'=>'A000000','telephone'=>'0661691111'],
    ['matricule'=>'1452606','nom'=>'HAMIDALLAH ILHAM','prenom'=>'ILHAM','grade'=>'TECH 1ER GRADE','cin'=>'BK109522','telephone'=>'0662087899'],
    ['matricule'=>'736948','nom'=>'HAMMAINI YOUSSEF','prenom'=>'YOUSSEF','grade'=>'TECH 1ER GRADE','cin'=>'A198980','telephone'=>'0662097844'],
    ['matricule'=>'737469','nom'=>'MAATAOUI SAID','prenom'=>'SAID','grade'=>'TECH 2EME GRADE','cin'=>'E246858','telephone'=>'0661080067'],


    ['matricule'=>'0','nom'=>'ZAABOUL BRAHIM','prenom'=>'BRAHIM','grade'=>'A000000','cin'=>'A000000','telephone'=>'0000000000'],
    ['matricule'=>'0','nom'=>'MBAREK IGHDEJ','prenom'=>'IGHDEJ','grade'=>'A000000','cin'=>'A000000','telephone'=>'0000000000'],
    ['matricule'=>'0','nom'=>'BRAHIM AMZIL','prenom'=>'AMZIL','grade'=>'A000000','cin'=>'A000000','telephone'=>'0000000000'],
    ['matricule'=>'0','nom'=>'MAHMOUL MOHAMMED','prenom'=>'MOHAMMED','grade'=>'A000000','cin'=>'A000000','telephone'=>'0000000000'],
    ['matricule'=>'0','nom'=>'BOUHSSINE OMAR','prenom'=>'OMAR','grade'=>'A000000','cin'=>'A000000','telephone'=>'0000000000'],
    ['matricule'=>'0','nom'=>'BRIK EL GAROUR','prenom'=>'GAROUR','grade'=>'A000000','cin'=>'A000000','telephone'=>'0000000000'],
    ['matricule'=>'0','nom'=>'AIT EIJOU SAID','prenom'=>'SAID','grade'=>'A000000','cin'=>'A000000','telephone'=>'0000000000'],
    ['matricule'=>'0','nom'=>'ELL HOUSSINE BOUARGUIOUN','prenom'=>'BOUARGUIOUN','grade'=>'A000000','cin'=>'A000000','telephone'=>'0000000000'],
    ['matricule'=>'0','nom'=>'GAJJA OMAR','prenom'=>'OMAR','grade'=>'A000000','cin'=>'A000000','telephone'=>'0000000000'],
    ['matricule'=>'0','nom'=>'ADDI HAFIDA','prenom'=>'HAFIDA','grade'=>'A000000','cin'=>'A000000','telephone'=>'0000000000'],
    ['matricule'=>'0','nom'=>'GASSOUS ABDELKRIM','prenom'=>'ABDELKRIM','grade'=>'A000000','cin'=>'E22643','telephone'=>'E22643'],
    ['matricule'=>'0','nom'=>'ENNACIRI MOHAMMED','prenom'=>'MOHAMMED','grade'=>'A000000','cin'=>'A000000','telephone'=>'0000000000'],
    ['matricule'=>'0','nom'=>'EL MOUTAZ ABDERRAHMANE','prenom'=>'ABDERRAHMANE','grade'=>'A000000','cin'=>'A000000','telephone'=>'0000000000'],
    ['matricule'=>'0','nom'=>'BOUKILI ABDELMOUGHIT','prenom'=>'ABDELMOUGHIT','grade'=>'A000000','cin'=>'A500561','telephone'=>'A500561'],
    ['matricule'=>'0','nom'=>'CHKEF TAHER','prenom'=>'TAHER','grade'=>'A000000','cin'=>'A000000','telephone'=>'0000000000'],
    ['matricule'=>'0','nom'=>'ERRACHIKI EL HASSAN','prenom'=>'HASSAN','grade'=>'A000000','cin'=>'HA4289','telephone'=>'HA4289'],
    ['matricule'=>'0','nom'=>'EL REDAN AHMED','prenom'=>'AHMED','grade'=>'A000000','cin'=>'A000000','telephone'=>'0000000000'],
    ['matricule'=>'0','nom'=>'MOUNIA BENRHANEM','prenom'=>'MOUNIA','grade'=>'A000000','cin'=>'A000000','telephone'=>'0000000000'],
    ['matricule'=>'0','nom'=>'BARKATE RACHID','prenom'=>'RACHID','grade'=>'A000000','cin'=>'A000000','telephone'=>'0662097456'],
    ['matricule'=>'0','nom'=>'BENJELLOUN RAJA','prenom'=>'RAJA','grade'=>'A000000','cin'=>'A000000','telephone'=>'0600709903'],
    ['matricule'=>'0','nom'=>'BENYARI MOHAMED','prenom'=>'MOHAMED','grade'=>'A000000','cin'=>'A000000','telephone'=>'0639299943'],
    ['matricule'=>'0','nom'=>'SIHAM MOKHTAR','prenom'=>'SIHAM','grade'=>'A000000','cin'=>'A000000','telephone'=>'0626201456'],
    ['matricule'=>'0','nom'=>'BAIKRO BRAHIM','prenom'=>'BRAHIM','grade'=>'A000000','cin'=>'A000000','telephone'=>'0000000000'],
        ];

        $tempMatricule = 3000000; // لأي matricule مفقود
        $tempCIN = 1;             // لأي CIN مفقود

        foreach ($adherents as $adherent) {

            // إذا matricule مفقود أو صفر أعطي واحد فريد مؤقت
            $matricule = (!empty($adherent['matricule']) && $adherent['matricule'] != '0')
                         ? $adherent['matricule']
                         : $tempMatricule++;

            // إذا CIN مفقود أو فارغ أعطي CIN مؤقت فريد
            $cin = (!empty($adherent['cin']) && $adherent['cin'] != 'A000000')
                   ? $adherent['cin']
                   : 'TEMP' . str_pad($tempCIN++, 4, '0', STR_PAD_LEFT);

            // توليد ايميل مؤقت إذا مفقود
            $email = strtolower($adherent['prenom'] . '.' . str_replace(' ', '', $adherent['nom']) . '@gmail.com');

            Adherent::create([
                'nom' => $adherent['nom'],
                'prenom' => $adherent['prenom'],
                'cin' => $cin,
                'email' => $email,
                'password' => Hash::make('password123'), // كلمة سر مؤقتة
                'telephone' => $adherent['telephone'] ?? '0000000000',
                'matricule' => $matricule,
                'grade' => $adherent['grade'] ?? 'ADJOINT 1ER GRADE',
                'echelle' => 1,
                'type' => 'statutaire',
                'role' => 'membre',
                'statut' => 'actif',
                'paiement_confirme' => false,
            ]);
        }
    }
}
