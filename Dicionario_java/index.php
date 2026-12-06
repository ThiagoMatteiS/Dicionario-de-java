<?php
$tabs = [
    'basico' => [
        'label' => 'Fundamentos',
        'icon' => '☕',
        'topics' => [
            [
                'title' => 'Estrutura Básica de um Programa Java',
                'tag' => 'Estrutura',
                'desc' => 'Todo programa Java começa com a definição de uma classe e o método <code>main</code>, que é o ponto de entrada da aplicação.',
                'code' => "public class MeuPrograma {\n    public static void main(String[] args) {\n        System.out.println(\"Olá, Mundo!\");\n    }\n}"
            ],
            [
                'title' => 'Variáveis e Tipos Primitivos',
                'tag' => 'Variáveis',
                'desc' => 'Java é uma linguagem tipada. Os principais tipos primitivos são: <code>int</code>, <code>double</code>, <code>float</code>, <code>char</code>, <code>boolean</code>, <code>long</code>, <code>byte</code> e <code>short</code>.',
                'code' => "int idade = 25;\ndouble salario = 3500.75;\nfloat altura = 1.75f;\nchar letra = 'A';\nboolean ativo = true;\nlong populacao = 8000000000L;\nString nome = \"Maria\"; // Não é primitivo, é objeto"
            ],
            [
                'title' => 'Operadores Aritméticos',
                'tag' => 'Operadores',
                'desc' => 'Realizam operações matemáticas entre valores numéricos.',
                'code' => "int a = 10, b = 3;\nint soma      = a + b;  // 13\nint subtracao = a - b;  // 7\nint produto   = a * b;  // 30\nint divisao   = a / b;  // 3  (inteira)\ndouble div    = (double) a / b; // 3.333...\nint resto     = a % b;  // 1"
            ],
            [
                'title' => 'Operadores Relacionais e Lógicos',
                'tag' => 'Operadores',
                'desc' => 'Usados para comparações e combinações de condições booleanas.',
                'code' => "// Relacionais\nboolean r1 = (5 > 3);   // true\nboolean r2 = (5 == 5);  // true\nboolean r3 = (5 != 4);  // true\nboolean r4 = (5 >= 6);  // false\n\n// Lógicos\nboolean l1 = (true && false); // false  (E)\nboolean l2 = (true || false); // true   (OU)\nboolean l3 = !true;           // false  (NÃO)"
            ],
            [
                'title' => 'Estrutura if / else if / else',
                'tag' => 'Controle',
                'desc' => 'Controla o fluxo do programa baseando-se em condições booleanas.',
                'code' => "int nota = 75;\n\nif (nota >= 90) {\n    System.out.println(\"A\");\n} else if (nota >= 70) {\n    System.out.println(\"B\");\n} else if (nota >= 50) {\n    System.out.println(\"C\");\n} else {\n    System.out.println(\"Reprovado\");\n}"
            ],
            [
                'title' => 'switch / case',
                'tag' => 'Controle',
                'desc' => 'Seleciona um bloco de código a executar com base no valor de uma variável.',
                'code' => "int dia = 3;\nString nomeDia;\n\nswitch (dia) {\n    case 1: nomeDia = \"Segunda\"; break;\n    case 2: nomeDia = \"Terça\";   break;\n    case 3: nomeDia = \"Quarta\";  break;\n    case 4: nomeDia = \"Quinta\";  break;\n    case 5: nomeDia = \"Sexta\";   break;\n    default: nomeDia = \"Fim de semana\";\n}\nSystem.out.println(nomeDia); // Quarta"
            ],
            [
                'title' => 'Loop for',
                'tag' => 'Laços',
                'desc' => 'Repete um bloco de código um número determinado de vezes.',
                'code' => "// for tradicional\nfor (int i = 0; i < 5; i++) {\n    System.out.println(\"i = \" + i);\n}\n\n// for-each (para arrays/coleções)\nint[] numeros = {10, 20, 30, 40};\nfor (int n : numeros) {\n    System.out.println(n);\n}"
            ],
            [
                'title' => 'Loop while e do-while',
                'tag' => 'Laços',
                'desc' => '<code>while</code> verifica a condição antes de executar. <code>do-while</code> executa ao menos uma vez.',
                'code' => "// while\nint x = 0;\nwhile (x < 3) {\n    System.out.println(\"x = \" + x);\n    x++;\n}\n\n// do-while\nint y = 0;\ndo {\n    System.out.println(\"y = \" + y);\n    y++;\n} while (y < 3);"
            ],
            [
                'title' => 'Arrays',
                'tag' => 'Arrays',
                'desc' => 'Estrutura de dados que armazena múltiplos valores do mesmo tipo em sequência.',
                'code' => "// Declaração e inicialização\nint[] notas = new int[5];\nnotas[0] = 90;\nnotas[1] = 85;\n\n// Inicialização direta\nString[] frutas = {\"Maçã\", \"Banana\", \"Laranja\"};\n\n// Percorrer\nfor (int i = 0; i < frutas.length; i++) {\n    System.out.println(frutas[i]);\n}\n\n// Array bidimensional (matriz)\nint[][] matriz = new int[3][3];\nmatriz[0][0] = 1;"
            ],
            [
                'title' => 'Métodos (Funções)',
                'tag' => 'Métodos',
                'desc' => 'Blocos de código reutilizáveis que realizam uma tarefa específica.',
                'code' => "public class Calculadora {\n\n    // Método com retorno\n    public static int somar(int a, int b) {\n        return a + b;\n    }\n\n    // Método sem retorno (void)\n    public static void saudar(String nome) {\n        System.out.println(\"Olá, \" + nome + \"!\");\n    }\n\n    public static void main(String[] args) {\n        int resultado = somar(5, 3); // 8\n        saudar(\"João\");\n    }\n}"
            ],
            [
                'title' => 'Classes e Objetos (POO)',
                'tag' => 'POO',
                'desc' => 'Java é orientado a objetos. Uma classe é o molde; um objeto é a instância.',
                'code' => "public class Pessoa {\n    String nome;\n    int idade;\n\n    // Construtor\n    public Pessoa(String nome, int idade) {\n        this.nome = nome;\n        this.idade = idade;\n    }\n\n    public void apresentar() {\n        System.out.println(\"Sou \" + nome + \", \" + idade + \" anos.\");\n    }\n}\n\n// Uso:\nPessoa p = new Pessoa(\"Ana\", 30);\np.apresentar();"
            ],
            [
                'title' => 'Herança e Polimorfismo',
                'tag' => 'POO',
                'desc' => 'Herança permite que uma classe filha herde atributos e métodos de uma classe pai. Polimorfismo permite sobrescrever comportamentos.',
                'code' => "public class Animal {\n    public void som() {\n        System.out.println(\"...\");\n    }\n}\n\npublic class Cachorro extends Animal {\n    @Override\n    public void som() {\n        System.out.println(\"Au au!\");\n    }\n}\n\npublic class Gato extends Animal {\n    @Override\n    public void som() {\n        System.out.println(\"Miau!\");\n    }\n}\n\n// Polimorfismo:\nAnimal a = new Cachorro();\na.som(); // Au au!"
            ],
            [
                'title' => 'Encapsulamento (get/set)',
                'tag' => 'POO',
                'desc' => 'Protege os atributos de uma classe usando modificadores de acesso e fornece acesso controlado via getters e setters.',
                'code' => "public class ContaBancaria {\n    private double saldo; // privado!\n\n    public double getSaldo() {\n        return saldo;\n    }\n\n    public void depositar(double valor) {\n        if (valor > 0) {\n            saldo += valor;\n        }\n    }\n\n    public boolean sacar(double valor) {\n        if (valor <= saldo) {\n            saldo -= valor;\n            return true;\n        }\n        return false;\n    }\n}"
            ],
            [
                'title' => 'Tratamento de Exceções (try/catch)',
                'tag' => 'Exceções',
                'desc' => 'Permite capturar e tratar erros em tempo de execução sem encerrar o programa abruptamente.',
                'code' => "try {\n    int resultado = 10 / 0; // ArithmeticException\n    System.out.println(resultado);\n} catch (ArithmeticException e) {\n    System.out.println(\"Erro: divisão por zero!\");\n    System.out.println(e.getMessage());\n} catch (Exception e) {\n    System.out.println(\"Erro genérico: \" + e.getMessage());\n} finally {\n    System.out.println(\"Bloco finally sempre executa.\");\n}"
            ],
            [
                'title' => 'ArrayList e List',
                'tag' => 'Coleções',
                'desc' => 'Lista dinâmica que cresce conforme necessário, ao contrário de arrays de tamanho fixo.',
                'code' => "import java.util.ArrayList;\n\nArrayList<String> nomes = new ArrayList<>();\nnomes.add(\"Alice\");\nnomes.add(\"Bob\");\nnomes.add(\"Carlos\");\n\nnomes.remove(\"Bob\");          // Remove por valor\nnomes.remove(0);              // Remove por índice\nSystem.out.println(nomes.size());     // Tamanho\nSystem.out.println(nomes.get(0));     // Acessa elemento\nSystem.out.println(nomes.contains(\"Alice\")); // true\n\nfor (String nome : nomes) {\n    System.out.println(nome);\n}"
            ],
            [
                'title' => 'HashMap',
                'tag' => 'Coleções',
                'desc' => 'Estrutura chave-valor para armazenar e recuperar dados rapidamente.',
                'code' => "import java.util.HashMap;\n\nHashMap<String, int> idades = new HashMap<>();\nidades.put(\"Ana\", 25);\nidades.put(\"Bruno\", 30);\nidades.put(\"Carla\", 22);\n\nSystem.out.println(idades.get(\"Ana\")); // 25\nSystem.out.println(idades.containsKey(\"Bruno\")); // true\nidades.remove(\"Carla\");\n\n// Percorrer\nfor (String chave : idades.keySet()) {\n    System.out.println(chave + \" -> \" + idades.get(chave));\n}"
            ],
        ]
    ],
    'joptionpane' => [
        'label' => 'JOptionPane',
        'icon' => '💬',
        'topics' => [
            [
                'title' => 'Importação necessária',
                'tag' => 'Setup',
                'desc' => 'Para usar JOptionPane, importe a biblioteca <code>javax.swing</code> no topo do arquivo.',
                'code' => "import javax.swing.JOptionPane;\n\n// Ou importe tudo do pacote swing:\nimport javax.swing.*;"
            ],
            [
                'title' => 'showMessageDialog — Exibir Mensagem',
                'tag' => 'Saída',
                'desc' => 'Exibe uma caixa de diálogo simples com uma mensagem para o usuário. Parâmetros: (pai, mensagem, título, tipoIcone).',
                'code' => "// Mensagem simples\nJOptionPane.showMessageDialog(null, \"Olá, Mundo!\");\n\n// Com título e ícone\nJOptionPane.showMessageDialog(\n    null,\n    \"Operação realizada com sucesso!\",\n    \"Sucesso\",\n    JOptionPane.INFORMATION_MESSAGE\n);\n\n// Tipos de ícone disponíveis:\n// JOptionPane.INFORMATION_MESSAGE  (ℹ️)\n// JOptionPane.WARNING_MESSAGE      (⚠️)\n// JOptionPane.ERROR_MESSAGE        (❌)\n// JOptionPane.QUESTION_MESSAGE     (❓)\n// JOptionPane.PLAIN_MESSAGE        (sem ícone)"
            ],
            [
                'title' => 'showInputDialog — Entrada de Dados',
                'tag' => 'Entrada',
                'desc' => 'Exibe uma caixa de diálogo com campo de texto para o usuário digitar um valor. Retorna uma <code>String</code>.',
                'code' => "// Entrada simples\nString nome = JOptionPane.showInputDialog(\"Digite seu nome:\");\nSystem.out.println(\"Olá, \" + nome);\n\n// Com título personalizado\nString idadeStr = JOptionPane.showInputDialog(\n    null,\n    \"Qual é sua idade?\",\n    \"Cadastro\",\n    JOptionPane.QUESTION_MESSAGE\n);\n\n// Converter para número\nint idade = Integer.parseInt(idadeStr);\ndouble salario = Double.parseDouble(\n    JOptionPane.showInputDialog(\"Salário:\")\n);"
            ],
            [
                'title' => 'showConfirmDialog — Confirmação',
                'tag' => 'Confirmação',
                'desc' => 'Exibe um diálogo com opções Sim/Não/Cancelar. Retorna um <code>int</code> indicando a escolha do usuário.',
                'code' => "int resposta = JOptionPane.showConfirmDialog(\n    null,\n    \"Deseja salvar as alterações?\",\n    \"Confirmar\",\n    JOptionPane.YES_NO_CANCEL_OPTION\n);\n\nif (resposta == JOptionPane.YES_OPTION) {\n    System.out.println(\"Usuário escolheu SIM\");\n} else if (resposta == JOptionPane.NO_OPTION) {\n    System.out.println(\"Usuário escolheu NÃO\");\n} else {\n    System.out.println(\"Cancelado\");\n}\n\n// Opções disponíveis:\n// JOptionPane.YES_NO_OPTION\n// JOptionPane.YES_NO_CANCEL_OPTION\n// JOptionPane.OK_CANCEL_OPTION\n\n// Valores de retorno:\n// JOptionPane.YES_OPTION    = 0\n// JOptionPane.NO_OPTION     = 1\n// JOptionPane.CANCEL_OPTION = 2\n// JOptionPane.OK_OPTION     = 0"
            ],
            [
                'title' => 'showOptionDialog — Diálogo Personalizado',
                'tag' => 'Avançado',
                'desc' => 'Versão mais completa que permite definir botões personalizados.',
                'code' => "String[] opcoes = {\"Vermelho\", \"Verde\", \"Azul\"};\n\nint escolha = JOptionPane.showOptionDialog(\n    null,                          // componente pai\n    \"Escolha sua cor favorita:\",   // mensagem\n    \"Cor Favorita\",                // título\n    JOptionPane.DEFAULT_OPTION,    // tipo de opção\n    JOptionPane.QUESTION_MESSAGE,  // tipo de ícone\n    null,                          // ícone customizado\n    opcoes,                        // botões\n    opcoes[0]                      // botão padrão\n);\n\nif (escolha >= 0) {\n    System.out.println(\"Cor: \" + opcoes[escolha]);\n}"
            ],
            [
                'title' => 'Exibindo Resultados de Cálculo',
                'tag' => 'Exemplo',
                'desc' => 'Exemplo completo: lê dois números, calcula a soma e exibe o resultado em uma caixa de diálogo.',
                'code' => "import javax.swing.JOptionPane;\n\npublic class Calculadora {\n    public static void main(String[] args) {\n        String input1 = JOptionPane.showInputDialog(\"Digite o 1º número:\");\n        String input2 = JOptionPane.showInputDialog(\"Digite o 2º número:\");\n\n        double n1 = Double.parseDouble(input1);\n        double n2 = Double.parseDouble(input2);\n        double soma = n1 + n2;\n\n        JOptionPane.showMessageDialog(\n            null,\n            \"Resultado: \" + n1 + \" + \" + n2 + \" = \" + soma,\n            \"Calculadora\",\n            JOptionPane.INFORMATION_MESSAGE\n        );\n    }\n}"
            ],
            [
                'title' => 'Validação de Entrada com Loop',
                'tag' => 'Exemplo',
                'desc' => 'Boas práticas: validar a entrada do usuário usando loop até receber um valor válido.',
                'code' => "import javax.swing.JOptionPane;\n\npublic class ValidacaoEntrada {\n    public static void main(String[] args) {\n        int numero = 0;\n        boolean valido = false;\n\n        while (!valido) {\n            try {\n                String entrada = JOptionPane.showInputDialog(\n                    \"Digite um número inteiro:\"\n                );\n\n                if (entrada == null) { // Usuário clicou Cancelar\n                    System.exit(0);\n                }\n\n                numero = Integer.parseInt(entrada.trim());\n                valido = true;\n\n            } catch (NumberFormatException e) {\n                JOptionPane.showMessageDialog(\n                    null,\n                    \"Valor inválido! Digite apenas números.\",\n                    \"Erro\",\n                    JOptionPane.ERROR_MESSAGE\n                );\n            }\n        }\n\n        JOptionPane.showMessageDialog(null, \"Número válido: \" + numero);\n    }\n}"
            ],
        ]
    ],
    'jframe' => [
        'label' => 'JFrame & Swing',
        'icon' => '🖼️',
        'topics' => [
            [
                'title' => 'Importações Swing',
                'tag' => 'Setup',
                'desc' => 'Para criar interfaces gráficas com JFrame, importe os pacotes <code>javax.swing</code> e <code>java.awt</code>.',
                'code' => "import javax.swing.*;         // JFrame, JButton, JLabel...\nimport java.awt.*;            // Color, Font, FlowLayout...\nimport java.awt.event.*;      // ActionListener, MouseListener..."
            ],
            [
                'title' => 'JFrame — Janela Principal',
                'tag' => 'Janela',
                'desc' => 'Cria a janela base da aplicação gráfica. Deve ser configurada antes de tornar-se visível.',
                'code' => "import javax.swing.*;\nimport java.awt.*;\n\npublic class MinhaJanela {\n    public static void main(String[] args) {\n        JFrame frame = new JFrame(\"Minha Aplicação\");\n\n        frame.setSize(600, 400);          // Largura x Altura\n        frame.setLocation(200, 100);      // Posição na tela (x, y)\n        frame.setDefaultCloseOperation(   // Ao fechar a janela:\n            JFrame.EXIT_ON_CLOSE          // encerra o programa\n        );\n        frame.setResizable(false);        // Impede redimensionar\n        frame.setLayout(null);            // Layout manual\n\n        frame.setVisible(true);           // Exibe a janela!\n    }\n}"
            ],
            [
                'title' => 'JLabel — Rótulo de Texto',
                'tag' => 'Componentes',
                'desc' => 'Componente para exibir texto ou imagem estático na tela.',
                'code' => "JLabel titulo = new JLabel(\"Bem-vindo!\");\ntitulo.setBounds(50, 30, 300, 30);    // x, y, largura, altura\ntitulo.setFont(new Font(\"Arial\", Font.BOLD, 20));\ntitulo.setForeground(Color.DARK_GRAY);\ntitulo.setHorizontalAlignment(SwingConstants.CENTER);\n\n// Alinhamentos:\n// SwingConstants.LEFT\n// SwingConstants.CENTER\n// SwingConstants.RIGHT\n\nframe.add(titulo);"
            ],
            [
                'title' => 'JButton — Botão',
                'tag' => 'Componentes',
                'desc' => 'Botão clicável que dispara ações através de <code>ActionListener</code>.',
                'code' => "JButton botao = new JButton(\"Clique aqui\");\nbotao.setBounds(100, 100, 150, 40);\nbotao.setBackground(new Color(70, 130, 180)); // Azul\nbotao.setForeground(Color.WHITE);\nbotao.setFont(new Font(\"Arial\", Font.BOLD, 14));\nbotao.setFocusPainted(false);   // Remove borda de foco\nbotao.setBorderPainted(false);  // Remove borda\nbotao.setCursor(new Cursor(Cursor.HAND_CURSOR));\n\n// Adicionar ação ao botão\nbotao.addActionListener(e -> {\n    JOptionPane.showMessageDialog(null, \"Botão clicado!\");\n});\n\nframe.add(botao);"
            ],
            [
                'title' => 'JTextField — Campo de Texto',
                'tag' => 'Componentes',
                'desc' => 'Campo de entrada de texto de linha única para o usuário digitar dados.',
                'code' => "JTextField campNome = new JTextField();\ncampNome.setBounds(100, 150, 200, 30);\ncampNome.setFont(new Font(\"Arial\", Font.PLAIN, 14));\ncampNome.setBackground(new Color(245, 245, 245));\ncampNome.setBorder(\n    BorderFactory.createLineBorder(Color.GRAY, 1)\n);\n\n// Texto placeholder (dica)\ncampNome.setText(\"Digite seu nome...\");\n\nframe.add(campNome);\n\n// Ler o valor digitado:\nString nome = campNome.getText();\n\n// Limpar o campo:\ncampNome.setText(\"\");"
            ],
            [
                'title' => 'JPasswordField — Campo de Senha',
                'tag' => 'Componentes',
                'desc' => 'Campo de texto que mascara os caracteres digitados, ideal para senhas.',
                'code' => "JPasswordField campSenha = new JPasswordField();\ncampSenha.setBounds(100, 200, 200, 30);\ncampSenha.setEchoChar('●');  // Caractere de máscara\n\nframe.add(campSenha);\n\n// Ler a senha (retorna char[])\nchar[] senha = campSenha.getPassword();\nString senhaStr = new String(senha);"
            ],
            [
                'title' => 'JTextArea — Área de Texto',
                'tag' => 'Componentes',
                'desc' => 'Campo de texto com múltiplas linhas para textos longos.',
                'code' => "JTextArea area = new JTextArea();\narea.setBounds(50, 50, 300, 150);\narea.setFont(new Font(\"Monospaced\", Font.PLAIN, 13));\narea.setLineWrap(true);       // Quebra de linha automática\narea.setWrapStyleWord(true);  // Não corta palavras\n\n// Adicionar com barra de rolagem\nJScrollPane scroll = new JScrollPane(area);\nscroll.setBounds(50, 50, 300, 150);\n\nframe.add(scroll);\n\n// Ler e escrever\nString texto = area.getText();\narea.setText(\"Novo texto\\nLinha 2\");\narea.append(\"\\nAdicionado ao final\");"
            ],
            [
                'title' => 'JComboBox — Lista Suspensa',
                'tag' => 'Componentes',
                'desc' => 'Menu dropdown que permite ao usuário selecionar uma opção de uma lista.',
                'code' => "String[] opcoes = {\"Opção 1\", \"Opção 2\", \"Opção 3\"};\nJComboBox<String> combo = new JComboBox<>(opcoes);\ncombo.setBounds(100, 250, 180, 30);\ncombo.setFont(new Font(\"Arial\", Font.PLAIN, 13));\n\n// Selecionar item por índice\ncombo.setSelectedIndex(0);\n\n// Ler item selecionado\nString selecionado = (String) combo.getSelectedItem();\nint indice = combo.getSelectedIndex();\n\n// Adicionar opção dinamicamente\ncombo.addItem(\"Opção 4\");\n\n// Evento de mudança\ncombo.addActionListener(e -> {\n    System.out.println(\"Selecionado: \" + combo.getSelectedItem());\n});\n\nframe.add(combo);"
            ],
            [
                'title' => 'JCheckBox e JRadioButton',
                'tag' => 'Componentes',
                'desc' => '<code>JCheckBox</code> permite múltiplas seleções. <code>JRadioButton</code> agrupa opções exclusivas com <code>ButtonGroup</code>.',
                'code' => "// CheckBox\nJCheckBox chkTermos = new JCheckBox(\"Aceito os termos\");\nchkTermos.setBounds(100, 300, 200, 25);\nboolean aceitou = chkTermos.isSelected();\n\nframe.add(chkTermos);\n\n// RadioButton (agrupados)\nJRadioButton rbMasculino = new JRadioButton(\"Masculino\");\nJRadioButton rbFeminino  = new JRadioButton(\"Feminino\");\nrbMasculino.setBounds(100, 330, 120, 25);\nrbFeminino.setBounds(220, 330, 120, 25);\n\nButtonGroup grupo = new ButtonGroup(); // Exclusividade\ngrupo.add(rbMasculino);\ngrupo.add(rbFeminino);\n\nframe.add(rbMasculino);\nframe.add(rbFeminino);"
            ],
            [
                'title' => 'JMenuBar — Barra de Menu',
                'tag' => 'Menus',
                'desc' => 'Cria a barra de menus no topo da janela com menus e itens clicáveis.',
                'code' => "JMenuBar menuBar = new JMenuBar();\n\n// Menu Arquivo\nJMenu menuArquivo = new JMenu(\"Arquivo\");\nJMenuItem itemNovo  = new JMenuItem(\"Novo\");\nJMenuItem itemAbrir = new JMenuItem(\"Abrir\");\nJMenuItem itemSair  = new JMenuItem(\"Sair\");\n\nitemSair.addActionListener(e -> System.exit(0));\n\nmenuArquivo.add(itemNovo);\nmenuArquivo.add(itemAbrir);\nmenuArquivo.addSeparator();  // Linha separadora\nmenuArquivo.add(itemSair);\n\n// Menu Editar\nJMenu menuEditar = new JMenu(\"Editar\");\nmenuEditar.add(new JMenuItem(\"Copiar\"));\nmenuEditar.add(new JMenuItem(\"Colar\"));\n\nmenuBar.add(menuArquivo);\nmenuBar.add(menuEditar);\n\nframe.setJMenuBar(menuBar);"
            ],
            [
                'title' => 'Layouts Gerenciadores',
                'tag' => 'Layout',
                'desc' => 'Gerenciadores de layout organizam automaticamente os componentes. Alternativa ao posicionamento manual com <code>setBounds</code>.',
                'code' => "// FlowLayout: componentes em linha, esquerda para direita\nframe.setLayout(new FlowLayout(FlowLayout.CENTER, 10, 10));\n\n// BorderLayout: divide em Norte, Sul, Leste, Oeste, Centro\nframe.setLayout(new BorderLayout());\nframe.add(new JButton(\"Topo\"),    BorderLayout.NORTH);\nframe.add(new JButton(\"Fundo\"),   BorderLayout.SOUTH);\nframe.add(new JButton(\"Centro\"),  BorderLayout.CENTER);\nframe.add(new JButton(\"Direita\"), BorderLayout.EAST);\nframe.add(new JButton(\"Esquerda\"),BorderLayout.WEST);\n\n// GridLayout: grade de linhas e colunas\nframe.setLayout(new GridLayout(3, 3, 5, 5)); // 3x3 com gap 5px\n\n// Para layout manual (sem gerenciador):\nframe.setLayout(null);\n// Depois use setBounds(x, y, largura, altura) em cada componente"
            ],
            [
                'title' => 'Usando JPanel como Container',
                'tag' => 'Layout',
                'desc' => '<code>JPanel</code> é um painel intermediário para agrupar e organizar componentes com mais controle.',
                'code' => "JPanel painel = new JPanel();\npainel.setLayout(null);\npainel.setBackground(new Color(240, 240, 240));\npainel.setBounds(0, 0, 600, 400);\n\nJLabel lbl = new JLabel(\"Nome:\");\nlbl.setBounds(50, 50, 80, 25);\npainel.add(lbl);\n\nJTextField txt = new JTextField();\ntxt.setBounds(140, 50, 200, 25);\npainel.add(txt);\n\nframe.add(painel);"
            ],
            [
                'title' => 'Formulário de Login Completo',
                'tag' => 'Exemplo',
                'desc' => 'Exemplo completo de uma tela de login com JFrame usando boas práticas.',
                'code' => "import javax.swing.*;\nimport java.awt.*;\n\npublic class Login extends JFrame {\n\n    private JTextField txtUsuario;\n    private JPasswordField txtSenha;\n    private JButton btnEntrar;\n\n    public Login() {\n        setTitle(\"Login\");\n        setSize(350, 250);\n        setLocationRelativeTo(null);  // Centraliza na tela\n        setDefaultCloseOperation(EXIT_ON_CLOSE);\n        setLayout(null);\n        setResizable(false);\n\n        JLabel lblUsuario = new JLabel(\"Usuário:\");\n        lblUsuario.setBounds(40, 50, 80, 25);\n        add(lblUsuario);\n\n        txtUsuario = new JTextField();\n        txtUsuario.setBounds(130, 50, 170, 28);\n        add(txtUsuario);\n\n        JLabel lblSenha = new JLabel(\"Senha:\");\n        lblSenha.setBounds(40, 95, 80, 25);\n        add(lblSenha);\n\n        txtSenha = new JPasswordField();\n        txtSenha.setBounds(130, 95, 170, 28);\n        add(txtSenha);\n\n        btnEntrar = new JButton(\"Entrar\");\n        btnEntrar.setBounds(110, 150, 120, 35);\n        btnEntrar.addActionListener(e -> autenticar());\n        add(btnEntrar);\n\n        setVisible(true);\n    }\n\n    private void autenticar() {\n        String usuario = txtUsuario.getText();\n        String senha = new String(txtSenha.getPassword());\n\n        if (usuario.equals(\"admin\") && senha.equals(\"1234\")) {\n            JOptionPane.showMessageDialog(this, \"Bem-vindo!\",\n                \"Sucesso\", JOptionPane.INFORMATION_MESSAGE);\n        } else {\n            JOptionPane.showMessageDialog(this,\n                \"Usuário ou senha incorretos!\",\n                \"Erro\", JOptionPane.ERROR_MESSAGE);\n        }\n    }\n\n    public static void main(String[] args) {\n        SwingUtilities.invokeLater(Login::new);\n    }\n}"
            ],
            [
                'title' => 'Eventos com ActionListener e MouseListener',
                'tag' => 'Eventos',
                'desc' => 'Permite reagir a interações do usuário como cliques, movimentos do mouse e teclas pressionadas.',
                'code' => "// ActionListener em botão (clique)\nbotao.addActionListener(new ActionListener() {\n    @Override\n    public void actionPerformed(ActionEvent e) {\n        System.out.println(\"Botão clicado!\");\n    }\n});\n\n// Lambda (Java 8+) — mais conciso:\nbotao.addActionListener(e -> System.out.println(\"Clicado!\"));\n\n// MouseListener no componente\npanel.addMouseListener(new MouseAdapter() {\n    @Override\n    public void mouseClicked(MouseEvent e) {\n        System.out.println(\"Mouse clicado em: \"\n            + e.getX() + \", \" + e.getY());\n    }\n    @Override\n    public void mouseEntered(MouseEvent e) {\n        panel.setBackground(Color.LIGHT_GRAY);\n    }\n    @Override\n    public void mouseExited(MouseEvent e) {\n        panel.setBackground(Color.WHITE);\n    }\n});\n\n// KeyListener em campo de texto\ntextField.addKeyListener(new KeyAdapter() {\n    @Override\n    public void keyPressed(KeyEvent e) {\n        if (e.getKeyCode() == KeyEvent.VK_ENTER) {\n            System.out.println(\"Enter pressionado!\");\n        }\n    }\n});"
            ],
            [
                'title' => 'Look and Feel — Estilo Visual',
                'tag' => 'Estilo',
                'desc' => 'Altera a aparência visual da aplicação para parecer mais com o sistema operacional ou usar estilos modernos.',
                'code' => "// Usar aparência nativa do sistema operacional\ntry {\n    UIManager.setLookAndFeel(\n        UIManager.getSystemLookAndFeelClassName()\n    );\n} catch (Exception e) {\n    e.printStackTrace();\n}\n\n// Usar aparência Nimbus (moderna, cross-platform)\ntry {\n    for (UIManager.LookAndFeelInfo info :\n         UIManager.getInstalledLookAndFeels()) {\n        if (\"Nimbus\".equals(info.getName())) {\n            UIManager.setLookAndFeel(info.getClassName());\n            break;\n        }\n    }\n} catch (Exception e) {\n    e.printStackTrace();\n}\n\n// IMPORTANTE: Defina antes de criar qualquer JFrame\n// e envolva a criação da janela em SwingUtilities.invokeLater()"
            ],
        ]
    ]
];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dicionário Java</title>
<link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;600&family=Syne:wght@400;600;700;800&display=swap" rel="stylesheet">
<style>
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  :root {
    --bg:        #0e0f13;
    --bg2:       #14161d;
    --bg3:       #1c1f2b;
    --border:    #2a2d3e;
    --accent:    #f97316;
    --accent2:   #fb923c;
    --text:      #e2e4ef;
    --muted:     #6b7280;
    --code-bg:   #111318;
    --radius:    10px;
    --tag-colors: #3b82f6, #8b5cf6, #10b981, #f59e0b, #ef4444, #06b6d4;
  }

  html { scroll-behavior: smooth; }

  body {
    font-family: 'Syne', sans-serif;
    background: var(--bg);
    color: var(--text);
    min-height: 100vh;
  }

  /* HEADER */
  header {
    background: var(--bg2);
    border-bottom: 1px solid var(--border);
    padding: 28px 40px;
    display: flex;
    align-items: center;
    gap: 20px;
    position: sticky;
    top: 0;
    z-index: 100;
  }

  .logo {
    font-size: 2rem;
    font-weight: 800;
    letter-spacing: -1px;
    line-height: 1;
  }
  .logo span { color: var(--accent); }

  .header-sub {
    font-size: .85rem;
    color: var(--muted);
    font-weight: 400;
    margin-left: auto;
    letter-spacing: .04em;
  }

  /* TABS NAV */
  nav.tabs {
    background: var(--bg2);
    border-bottom: 1px solid var(--border);
    padding: 0 40px;
    display: flex;
    gap: 4px;
  }

  nav.tabs a {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 14px 22px;
    font-size: .9rem;
    font-weight: 600;
    color: var(--muted);
    text-decoration: none;
    border-bottom: 2px solid transparent;
    transition: color .2s, border-color .2s;
    letter-spacing: .02em;
  }

  nav.tabs a:hover { color: var(--text); }
  nav.tabs a.active {
    color: var(--accent);
    border-bottom-color: var(--accent);
  }

  .tab-icon { font-size: 1.05rem; }

  /* CONTENT */
  .page {
    max-width: 980px;
    margin: 0 auto;
    padding: 48px 24px 80px;
  }

  .section-header {
    margin-bottom: 36px;
  }
  .section-title {
    font-size: 2rem;
    font-weight: 800;
    letter-spacing: -1px;
    line-height: 1.1;
  }
  .section-title .icon { margin-right: 10px; }
  .section-desc {
    margin-top: 8px;
    color: var(--muted);
    font-size: .95rem;
    font-weight: 400;
  }

  /* SEARCH */
  .search-wrap {
    margin-bottom: 36px;
    position: relative;
  }
  .search-wrap input {
    width: 100%;
    background: var(--bg3);
    border: 1px solid var(--border);
    color: var(--text);
    font-family: 'Syne', sans-serif;
    font-size: .95rem;
    padding: 12px 18px 12px 42px;
    border-radius: var(--radius);
    outline: none;
    transition: border-color .2s;
  }
  .search-wrap input:focus { border-color: var(--accent); }
  .search-wrap input::placeholder { color: var(--muted); }
  .search-wrap .ico {
    position: absolute;
    left: 14px; top: 50%;
    transform: translateY(-50%);
    color: var(--muted);
    font-size: 1rem;
    pointer-events: none;
  }

  /* TOPICS GRID */
  .topics { display: grid; gap: 16px; }

  /* CARD */
  .card {
    background: var(--bg2);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    overflow: hidden;
    transition: border-color .2s, transform .15s;
  }
  .card:hover {
    border-color: var(--accent);
    transform: translateY(-2px);
  }

  .card-head {
    padding: 18px 22px 14px;
    display: flex;
    align-items: flex-start;
    gap: 12px;
    cursor: pointer;
    user-select: none;
  }

  .card-body { flex: 1; }

  .card-top {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
    margin-bottom: 6px;
  }

  .card-title {
    font-size: 1.02rem;
    font-weight: 700;
    line-height: 1.3;
  }

  .tag {
    font-size: .7rem;
    font-weight: 700;
    padding: 2px 9px;
    border-radius: 99px;
    letter-spacing: .06em;
    text-transform: uppercase;
    opacity: .85;
  }

  .card-desc {
    font-size: .88rem;
    color: #9ca3af;
    font-weight: 400;
    line-height: 1.55;
  }
  .card-desc code {
    background: var(--bg3);
    color: var(--accent2);
    padding: 1px 5px;
    border-radius: 4px;
    font-family: 'JetBrains Mono', monospace;
    font-size: .82em;
  }

  .toggle-btn {
    margin-left: auto;
    width: 28px; height: 28px;
    background: var(--bg3);
    border: 1px solid var(--border);
    border-radius: 6px;
    color: var(--muted);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: .8rem;
    flex-shrink: 0;
    transition: background .2s, color .2s;
    cursor: pointer;
  }
  .card.open .toggle-btn {
    background: var(--accent);
    color: #fff;
    border-color: var(--accent);
  }

  /* CODE BLOCK */
  .code-wrap {
    max-height: 0;
    overflow: hidden;
    transition: max-height .35s ease;
  }
  .card.open .code-wrap { max-height: 1200px; }

  .code-inner {
    border-top: 1px solid var(--border);
    position: relative;
  }

  pre {
    background: var(--code-bg);
    padding: 20px 22px;
    overflow-x: auto;
    font-family: 'JetBrains Mono', monospace;
    font-size: .82rem;
    line-height: 1.75;
    color: #c9d1d9;
    white-space: pre;
  }

  .copy-btn {
    position: absolute;
    top: 10px; right: 12px;
    background: var(--bg3);
    border: 1px solid var(--border);
    color: var(--muted);
    font-family: 'Syne', sans-serif;
    font-size: .72rem;
    font-weight: 600;
    padding: 4px 10px;
    border-radius: 6px;
    cursor: pointer;
    letter-spacing: .04em;
    transition: background .2s, color .2s;
    z-index: 2;
  }
  .copy-btn:hover { background: var(--accent); color: #fff; border-color: var(--accent); }

  /* Syntax highlight */
  .kw  { color: #ff7b72; }   /* keywords */
  .st  { color: #a5d6ff; }   /* strings */
  .cm  { color: #5c6773; font-style: italic; }  /* comments */
  .cl  { color: #ffa657; }   /* classes / types */
  .fn  { color: #d2a8ff; }   /* functions */
  .nm  { color: #79c0ff; }   /* numbers */
  .op  { color: #e6edf3; }   /* operators */

  /* No-results */
  .no-results {
    text-align: center;
    padding: 60px 20px;
    color: var(--muted);
  }
  .no-results .nr-icon { font-size: 2.5rem; margin-bottom: 12px; }

  /* Footer */
  footer {
    text-align: center;
    padding: 32px;
    color: var(--muted);
    font-size: .8rem;
    border-top: 1px solid var(--border);
    font-weight: 400;
  }
  footer a { color: var(--accent); text-decoration: none; }

  /* Responsive */
  @media (max-width: 640px) {
    header { padding: 20px 20px; }
    nav.tabs { padding: 0 16px; overflow-x: auto; }
    .page { padding: 28px 16px 60px; }
    .logo { font-size: 1.5rem; }
    .header-sub { display: none; }
  }
</style>
</head>
<body>

<header>
  <div class="logo">☕ <span>Java</span>Dict</div>
  <span class="header-sub">Referência rápida de Java · Swing · JOptionPane</span>
</header>

<?php
$activeTab = isset($_GET['tab']) && array_key_exists($_GET['tab'], $tabs) ? $_GET['tab'] : 'basico';
?>

<nav class="tabs">
<?php foreach ($tabs as $key => $tab): ?>
  <a href="?tab=<?= $key ?>" class="<?= $key === $activeTab ? 'active' : '' ?>">
    <span class="tab-icon"><?= $tab['icon'] ?></span>
    <?= htmlspecialchars($tab['label']) ?>
  </a>
<?php endforeach; ?>
</nav>

<?php
$tab = $tabs[$activeTab];

// Tag color mapping
$tagColors = [
  'Setup' => '#3b82f6',
  'Estrutura' => '#8b5cf6',
  'Variáveis' => '#10b981',
  'Operadores' => '#f59e0b',
  'Controle' => '#ef4444',
  'Laços' => '#06b6d4',
  'Arrays' => '#f97316',
  'Métodos' => '#a855f7',
  'POO' => '#14b8a6',
  'Exceções' => '#dc2626',
  'Coleções' => '#16a34a',
  'Saída' => '#0ea5e9',
  'Entrada' => '#84cc16',
  'Confirmação' => '#f59e0b',
  'Avançado' => '#ec4899',
  'Exemplo' => '#6366f1',
  'Janela' => '#3b82f6',
  'Componentes' => '#8b5cf6',
  'Menus' => '#f97316',
  'Layout' => '#06b6d4',
  'Eventos' => '#ef4444',
  'Estilo' => '#a855f7',
];

function tagColor($tag, $map) {
  return isset($map[$tag]) ? $map[$tag] : '#6b7280';
}

function highlightJava($code) {
  $code = htmlspecialchars($code, ENT_QUOTES, 'UTF-8');
  // Comments
  $code = preg_replace('/(\/\/[^\n]*)/', '<span class="cm">$1</span>', $code);
  // Strings
  $code = preg_replace('/(&quot;[^&]*&quot;)/', '<span class="st">$1</span>', $code);
  // Keywords
  $kws = ['public','private','protected','static','void','class','new','return',
          'if','else','for','while','do','switch','case','break','default','import',
          'extends','implements','interface','abstract','final','try','catch','finally',
          'throws','throw','this','super','null','true','false','instanceof','int',
          'double','float','char','boolean','long','byte','short','String'];
  foreach ($kws as $kw) {
    $code = preg_replace('/\b(' . $kw . ')\b(?![^<]*>)/', '<span class="kw">$1</span>', $code);
  }
  // Numbers
  $code = preg_replace('/\b(\d+\.?\d*[fLd]?)\b(?![^<]*>)/', '<span class="nm">$1</span>', $code);
  // Types/Classes (capital)
  $code = preg_replace('/\b([A-Z][A-Za-z0-9_]*)\b(?![^<]*>)/', '<span class="cl">$1</span>', $code);

  return $code;
}
?>

<main class="page">
  <div class="section-header">
    <div class="section-title"><span class="icon"><?= $tab['icon'] ?></span><?= htmlspecialchars($tab['label']) ?></div>
    <div class="section-desc">
      <?php
      $descs = [
        'basico' => 'Conceitos fundamentais da linguagem Java: tipos, estruturas de controle, orientação a objetos e coleções.',
        'joptionpane' => 'Diálogos prontos do Swing para entrada, saída e confirmação — sem precisar construir uma janela.',
        'jframe' => 'Construção de interfaces gráficas completas com JFrame, componentes Swing, layouts e eventos.'
      ];
      echo $descs[$activeTab] ?? '';
      ?>
    </div>
  </div>

  <div class="search-wrap">
    <span class="ico">🔍</span>
    <input type="text" id="searchInput" placeholder="Buscar comando, tópico ou palavra-chave…" autocomplete="off">
  </div>

  <div class="topics" id="topicsList">
    <?php foreach ($tab['topics'] as $i => $topic):
      $color = tagColor($topic['tag'], $tagColors);
    ?>
    <div class="card" id="card-<?= $i ?>" data-title="<?= htmlspecialchars(strtolower($topic['title'])) ?>" data-tag="<?= htmlspecialchars(strtolower($topic['tag'])) ?>" data-desc="<?= htmlspecialchars(strtolower(strip_tags($topic['desc']))) ?>">
      <div class="card-head" onclick="toggleCard(<?= $i ?>)">
        <div class="card-body">
          <div class="card-top">
            <span class="card-title"><?= htmlspecialchars($topic['title']) ?></span>
            <span class="tag" style="background:<?= $color ?>22;color:<?= $color ?>"><?= htmlspecialchars($topic['tag']) ?></span>
          </div>
          <div class="card-desc"><?= $topic['desc'] ?></div>
        </div>
        <button class="toggle-btn" aria-label="Expandir">▾</button>
      </div>
      <div class="code-wrap">
        <div class="code-inner">
          <button class="copy-btn" onclick="copyCode(this)">COPIAR</button>
          <pre><?= highlightJava($topic['code']) ?></pre>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
    <div class="no-results" id="noResults" style="display:none">
      <div class="nr-icon">🔎</div>
      <p>Nenhum resultado encontrado para sua busca.</p>
    </div>
  </div>
</main>

<footer>
  JavaDict — Dicionário de referência Java &nbsp;·&nbsp; Fundamentos · JOptionPane · JFrame &nbsp;·&nbsp; <a href="?tab=basico">Início</a>
</footer>

<script>
function toggleCard(i) {
  const card = document.getElementById('card-' + i);
  card.classList.toggle('open');
}

function copyCode(btn) {
  const pre = btn.nextElementSibling;
  const text = pre.innerText;
  navigator.clipboard.writeText(text).then(() => {
    btn.textContent = '✓ COPIADO';
    setTimeout(() => btn.textContent = 'COPIAR', 1800);
  });
}

document.getElementById('searchInput').addEventListener('input', function () {
  const q = this.value.toLowerCase().trim();
  const cards = document.querySelectorAll('.card[id^="card-"]');
  let visible = 0;
  cards.forEach(card => {
    const match = !q ||
      card.dataset.title.includes(q) ||
      card.dataset.tag.includes(q) ||
      card.dataset.desc.includes(q);
    card.style.display = match ? '' : 'none';
    if (match) visible++;
  });
  document.getElementById('noResults').style.display = visible === 0 ? '' : 'none';
});

// Open first card by default
const first = document.querySelector('.card');
if (first) first.classList.add('open');
</script>
</body>
</html>