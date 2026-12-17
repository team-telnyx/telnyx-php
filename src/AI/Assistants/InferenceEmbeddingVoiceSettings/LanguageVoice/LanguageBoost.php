<?php

declare(strict_types=1);

namespace Telnyx\AI\Assistants\InferenceEmbeddingVoiceSettings\LanguageVoice;

/**
 * Language boost for the entry's voice. The accepted values depend on the entry's voice (the common set below is the superset; the API rejects a value the entry's voice does not accept). Set to `auto` for automatic language detection. Dynamic variable templates are only supported on the assistant-level `voice_settings.language_boost`, not on an entry.
 *
 * The plain language names here are the common superset; the regional locales in this list are accepted only when the entry's voice is a Telnyx Ultra voice (`Telnyx.Ultra.*`), which also accepts them in `<base>-<REGION>` form (`es-MX`, `en-GB`, …), canonicalized the same way as the parent `voice_settings.language_boost`.
 */
enum LanguageBoost: string
{
    case AUTO = 'auto';

    case AFRIKAANS = 'Afrikaans';

    case ARABIC = 'Arabic';

    case BENGALI = 'Bengali';

    case BULGARIAN = 'Bulgarian';

    case CATALAN = 'Catalan';

    case CHINESE = 'Chinese';

    case CHINESE_YUE = 'Chinese,Yue';

    case CROATIAN = 'Croatian';

    case CZECH = 'Czech';

    case DANISH = 'Danish';

    case DUTCH = 'Dutch';

    case ENGLISH = 'English';

    case FILIPINO = 'Filipino';

    case FINNISH = 'Finnish';

    case FRENCH = 'French';

    case GEORGIAN = 'Georgian';

    case GERMAN = 'German';

    case GREEK = 'Greek';

    case GUJARATI = 'Gujarati';

    case HEBREW = 'Hebrew';

    case HINDI = 'Hindi';

    case HUNGARIAN = 'Hungarian';

    case INDONESIAN = 'Indonesian';

    case ITALIAN = 'Italian';

    case JAPANESE = 'Japanese';

    case KANNADA = 'Kannada';

    case KOREAN = 'Korean';

    case MALAY = 'Malay';

    case MALAYALAM = 'Malayalam';

    case MARATHI = 'Marathi';

    case M_ORI = 'Māori';

    case NORWEGIAN = 'Norwegian';

    case NYNORSK = 'Nynorsk';

    case PERSIAN = 'Persian';

    case POLISH = 'Polish';

    case PORTUGUESE = 'Portuguese';

    case PUNJABI = 'Punjabi';

    case ROMANIAN = 'Romanian';

    case RUSSIAN = 'Russian';

    case SLOVAK = 'Slovak';

    case SLOVENIAN = 'Slovenian';

    case SPANISH = 'Spanish';

    case SWEDISH = 'Swedish';

    case TAGALOG = 'Tagalog';

    case TAMIL = 'Tamil';

    case TELUGU = 'Telugu';

    case THAI = 'Thai';

    case TURKISH = 'Turkish';

    case UKRAINIAN = 'Ukrainian';

    case VIETNAMESE = 'Vietnamese';

    case BG_BG = 'bg-BG';

    case BN_IN = 'bn-IN';

    case CS_CZ = 'cs-CZ';

    case DA_DK = 'da-DK';

    case DE_DE = 'de-DE';

    case EL_GR = 'el-GR';

    case EN_AU = 'en-AU';

    case EN_CA = 'en-CA';

    case EN_GB = 'en-GB';

    case EN_IE = 'en-IE';

    case EN_IN = 'en-IN';

    case EN_NZ = 'en-NZ';

    case EN_SG = 'en-SG';

    case EN_US = 'en-US';

    case EN_ZA = 'en-ZA';

    case ES_ES = 'es-ES';

    case ES_MX = 'es-MX';

    case ES_US = 'es-US';

    case FI_FI = 'fi-FI';

    case FR_CA = 'fr-CA';

    case FR_FR = 'fr-FR';

    case GU_IN = 'gu-IN';

    case HE_IL = 'he-IL';

    case HI_IN = 'hi-IN';

    case HR_HR = 'hr-HR';

    case HU_HU = 'hu-HU';

    case ID_ID = 'id-ID';

    case IT_IT = 'it-IT';

    case JA_JP = 'ja-JP';

    case KA_GE = 'ka-GE';

    case KN_IN = 'kn-IN';

    case KO_KR = 'ko-KR';

    case ML_IN = 'ml-IN';

    case MR_IN = 'mr-IN';

    case MS_MY = 'ms-MY';

    case NL_BE = 'nl-BE';

    case NL_NL = 'nl-NL';

    case NO_NO = 'no-NO';

    case OR_IN = 'or-IN';

    case PA_IN = 'pa-IN';

    case PL_PL = 'pl-PL';

    case PT_BR = 'pt-BR';

    case PT_PT = 'pt-PT';

    case RO_RO = 'ro-RO';

    case RU_RU = 'ru-RU';

    case SK_SK = 'sk-SK';

    case SV_SE = 'sv-SE';

    case TA_IN = 'ta-IN';

    case TE_IN = 'te-IN';

    case TH_TH = 'th-TH';

    case TL_PH = 'tl-PH';

    case TR_TR = 'tr-TR';

    case UK_UA = 'uk-UA';

    case UR_IN = 'ur-IN';

    case VI_VN = 'vi-VN';

    case ZH_CN = 'zh-CN';
}
