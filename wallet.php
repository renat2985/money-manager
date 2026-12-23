<?php
declare(strict_types=1);
/*
 * Money Manager — AGPL-3.0-only.
 * Copyright (C) 2026 Renat K. (renat2985) for the original Money Manager contributions.
 * Original project: https://github.com/renat2985/money-manager
 *
 * Additional attribution term under GNU AGPL v3 section 7(b). For the
 * original AGPL-covered Money Manager contributions owned by Renat K. (renat2985),
 * preserve the copyright notice and original project URL above in the
 * source and in the displayed legal notices of versions containing them.
 *
 * Includes openGym frontend/src/index.css and browser UI utilities, revision e4a68a9.
 * openGym © 2026 Duarte Santos: https://github.com/DuarteSantos8/openGym
 * Money Manager modifications: PHP backend and financial UI, 2026.
 * The complete license is embedded in this file. Corresponding source: ?source=1
 */
/*
                    GNU AFFERO GENERAL PUBLIC LICENSE
                       Version 3, 19 November 2007

 Copyright (C) 2007 Free Software Foundation, Inc. <https://fsf.org/>
 Everyone is permitted to copy and distribute verbatim copies
 of this license document, but changing it is not allowed.

                            Preamble

  The GNU Affero General Public License is a free, copyleft license for
software and other kinds of works, specifically designed to ensure
cooperation with the community in the case of network server software.

  The licenses for most software and other practical works are designed
to take away your freedom to share and change the works.  By contrast,
our General Public Licenses are intended to guarantee your freedom to
share and change all versions of a program--to make sure it remains free
software for all its users.

  When we speak of free software, we are referring to freedom, not
price.  Our General Public Licenses are designed to make sure that you
have the freedom to distribute copies of free software (and charge for
them if you wish), that you receive source code or can get it if you
want it, that you can change the software or use pieces of it in new
free programs, and that you know you can do these things.

  Developers that use our General Public Licenses protect your rights
with two steps: (1) assert copyright on the software, and (2) offer
you this License which gives you legal permission to copy, distribute
and/or modify the software.

  A secondary benefit of defending all users' freedom is that
improvements made in alternate versions of the program, if they
receive widespread use, become available for other developers to
incorporate.  Many developers of free software are heartened and
encouraged by the resulting cooperation.  However, in the case of
software used on network servers, this result may fail to come about.
The GNU General Public License permits making a modified version and
letting the public access it on a server without ever releasing its
source code to the public.

  The GNU Affero General Public License is designed specifically to
ensure that, in such cases, the modified source code becomes available
to the community.  It requires the operator of a network server to
provide the source code of the modified version running there to the
users of that server.  Therefore, public use of a modified version, on
a publicly accessible server, gives the public access to the source
code of the modified version.

  An older license, called the Affero General Public License and
published by Affero, was designed to accomplish similar goals.  This is
a different license, not a version of the Affero GPL, but Affero has
released a new version of the Affero GPL which permits relicensing under
this license.

  The precise terms and conditions for copying, distribution and
modification follow.

                       TERMS AND CONDITIONS

  0. Definitions.

  "This License" refers to version 3 of the GNU Affero General Public License.

  "Copyright" also means copyright-like laws that apply to other kinds of
works, such as semiconductor masks.

  "The Program" refers to any copyrightable work licensed under this
License.  Each licensee is addressed as "you".  "Licensees" and
"recipients" may be individuals or organizations.

  To "modify" a work means to copy from or adapt all or part of the work
in a fashion requiring copyright permission, other than the making of an
exact copy.  The resulting work is called a "modified version" of the
earlier work or a work "based on" the earlier work.

  A "covered work" means either the unmodified Program or a work based
on the Program.

  To "propagate" a work means to do anything with it that, without
permission, would make you directly or secondarily liable for
infringement under applicable copyright law, except executing it on a
computer or modifying a private copy.  Propagation includes copying,
distribution (with or without modification), making available to the
public, and in some countries other activities as well.

  To "convey" a work means any kind of propagation that enables other
parties to make or receive copies.  Mere interaction with a user through
a computer network, with no transfer of a copy, is not conveying.

  An interactive user interface displays "Appropriate Legal Notices"
to the extent that it includes a convenient and prominently visible
feature that (1) displays an appropriate copyright notice, and (2)
tells the user that there is no warranty for the work (except to the
extent that warranties are provided), that licensees may convey the
work under this License, and how to view a copy of this License.  If
the interface presents a list of user commands or options, such as a
menu, a prominent item in the list meets this criterion.

  1. Source Code.

  The "source code" for a work means the preferred form of the work
for making modifications to it.  "Object code" means any non-source
form of a work.

  A "Standard Interface" means an interface that either is an official
standard defined by a recognized standards body, or, in the case of
interfaces specified for a particular programming language, one that
is widely used among developers working in that language.

  The "System Libraries" of an executable work include anything, other
than the work as a whole, that (a) is included in the normal form of
packaging a Major Component, but which is not part of that Major
Component, and (b) serves only to enable use of the work with that
Major Component, or to implement a Standard Interface for which an
implementation is available to the public in source code form.  A
"Major Component", in this context, means a major essential component
(kernel, window system, and so on) of the specific operating system
(if any) on which the executable work runs, or a compiler used to
produce the work, or an object code interpreter used to run it.

  The "Corresponding Source" for a work in object code form means all
the source code needed to generate, install, and (for an executable
work) run the object code and to modify the work, including scripts to
control those activities.  However, it does not include the work's
System Libraries, or general-purpose tools or generally available free
programs which are used unmodified in performing those activities but
which are not part of the work.  For example, Corresponding Source
includes interface definition files associated with source files for
the work, and the source code for shared libraries and dynamically
linked subprograms that the work is specifically designed to require,
such as by intimate data communication or control flow between those
subprograms and other parts of the work.

  The Corresponding Source need not include anything that users
can regenerate automatically from other parts of the Corresponding
Source.

  The Corresponding Source for a work in source code form is that
same work.

  2. Basic Permissions.

  All rights granted under this License are granted for the term of
copyright on the Program, and are irrevocable provided the stated
conditions are met.  This License explicitly affirms your unlimited
permission to run the unmodified Program.  The output from running a
covered work is covered by this License only if the output, given its
content, constitutes a covered work.  This License acknowledges your
rights of fair use or other equivalent, as provided by copyright law.

  You may make, run and propagate covered works that you do not
convey, without conditions so long as your license otherwise remains
in force.  You may convey covered works to others for the sole purpose
of having them make modifications exclusively for you, or provide you
with facilities for running those works, provided that you comply with
the terms of this License in conveying all material for which you do
not control copyright.  Those thus making or running the covered works
for you must do so exclusively on your behalf, under your direction
and control, on terms that prohibit them from making any copies of
your copyrighted material outside their relationship with you.

  Conveying under any other circumstances is permitted solely under
the conditions stated below.  Sublicensing is not allowed; section 10
makes it unnecessary.

  3. Protecting Users' Legal Rights From Anti-Circumvention Law.

  No covered work shall be deemed part of an effective technological
measure under any applicable law fulfilling obligations under article
11 of the WIPO copyright treaty adopted on 20 December 1996, or
similar laws prohibiting or restricting circumvention of such
measures.

  When you convey a covered work, you waive any legal power to forbid
circumvention of technological measures to the extent such circumvention
is effected by exercising rights under this License with respect to
the covered work, and you disclaim any intention to limit operation or
modification of the work as a means of enforcing, against the work's
users, your or third parties' legal rights to forbid circumvention of
technological measures.

  4. Conveying Verbatim Copies.

  You may convey verbatim copies of the Program's source code as you
receive it, in any medium, provided that you conspicuously and
appropriately publish on each copy an appropriate copyright notice;
keep intact all notices stating that this License and any
non-permissive terms added in accord with section 7 apply to the code;
keep intact all notices of the absence of any warranty; and give all
recipients a copy of this License along with the Program.

  You may charge any price or no price for each copy that you convey,
and you may offer support or warranty protection for a fee.

  5. Conveying Modified Source Versions.

  You may convey a work based on the Program, or the modifications to
produce it from the Program, in the form of source code under the
terms of section 4, provided that you also meet all of these conditions:

    a) The work must carry prominent notices stating that you modified
    it, and giving a relevant date.

    b) The work must carry prominent notices stating that it is
    released under this License and any conditions added under section
    7.  This requirement modifies the requirement in section 4 to
    "keep intact all notices".

    c) You must license the entire work, as a whole, under this
    License to anyone who comes into possession of a copy.  This
    License will therefore apply, along with any applicable section 7
    additional terms, to the whole of the work, and all its parts,
    regardless of how they are packaged.  This License gives no
    permission to license the work in any other way, but it does not
    invalidate such permission if you have separately received it.

    d) If the work has interactive user interfaces, each must display
    Appropriate Legal Notices; however, if the Program has interactive
    interfaces that do not display Appropriate Legal Notices, your
    work need not make them do so.

  A compilation of a covered work with other separate and independent
works, which are not by their nature extensions of the covered work,
and which are not combined with it such as to form a larger program,
in or on a volume of a storage or distribution medium, is called an
"aggregate" if the compilation and its resulting copyright are not
used to limit the access or legal rights of the compilation's users
beyond what the individual works permit.  Inclusion of a covered work
in an aggregate does not cause this License to apply to the other
parts of the aggregate.

  6. Conveying Non-Source Forms.

  You may convey a covered work in object code form under the terms
of sections 4 and 5, provided that you also convey the
machine-readable Corresponding Source under the terms of this License,
in one of these ways:

    a) Convey the object code in, or embodied in, a physical product
    (including a physical distribution medium), accompanied by the
    Corresponding Source fixed on a durable physical medium
    customarily used for software interchange.

    b) Convey the object code in, or embodied in, a physical product
    (including a physical distribution medium), accompanied by a
    written offer, valid for at least three years and valid for as
    long as you offer spare parts or customer support for that product
    model, to give anyone who possesses the object code either (1) a
    copy of the Corresponding Source for all the software in the
    product that is covered by this License, on a durable physical
    medium customarily used for software interchange, for a price no
    more than your reasonable cost of physically performing this
    conveying of source, or (2) access to copy the
    Corresponding Source from a network server at no charge.

    c) Convey individual copies of the object code with a copy of the
    written offer to provide the Corresponding Source.  This
    alternative is allowed only occasionally and noncommercially, and
    only if you received the object code with such an offer, in accord
    with subsection 6b.

    d) Convey the object code by offering access from a designated
    place (gratis or for a charge), and offer equivalent access to the
    Corresponding Source in the same way through the same place at no
    further charge.  You need not require recipients to copy the
    Corresponding Source along with the object code.  If the place to
    copy the object code is a network server, the Corresponding Source
    may be on a different server (operated by you or a third party)
    that supports equivalent copying facilities, provided you maintain
    clear directions next to the object code saying where to find the
    Corresponding Source.  Regardless of what server hosts the
    Corresponding Source, you remain obligated to ensure that it is
    available for as long as needed to satisfy these requirements.

    e) Convey the object code using peer-to-peer transmission, provided
    you inform other peers where the object code and Corresponding
    Source of the work are being offered to the general public at no
    charge under subsection 6d.

  A separable portion of the object code, whose source code is excluded
from the Corresponding Source as a System Library, need not be
included in conveying the object code work.

  A "User Product" is either (1) a "consumer product", which means any
tangible personal property which is normally used for personal, family,
or household purposes, or (2) anything designed or sold for incorporation
into a dwelling.  In determining whether a product is a consumer product,
doubtful cases shall be resolved in favor of coverage.  For a particular
product received by a particular user, "normally used" refers to a
typical or common use of that class of product, regardless of the status
of the particular user or of the way in which the particular user
actually uses, or expects or is expected to use, the product.  A product
is a consumer product regardless of whether the product has substantial
commercial, industrial or non-consumer uses, unless such uses represent
the only significant mode of use of the product.

  "Installation Information" for a User Product means any methods,
procedures, authorization keys, or other information required to install
and execute modified versions of a covered work in that User Product from
a modified version of its Corresponding Source.  The information must
suffice to ensure that the continued functioning of the modified object
code is in no case prevented or interfered with solely because
modification has been made.

  If you convey an object code work under this section in, or with, or
specifically for use in, a User Product, and the conveying occurs as
part of a transaction in which the right of possession and use of the
User Product is transferred to the recipient in perpetuity or for a
fixed term (regardless of how the transaction is characterized), the
Corresponding Source conveyed under this section must be accompanied
by the Installation Information.  But this requirement does not apply
if neither you nor any third party retains the ability to install
modified object code on the User Product (for example, the work has
been installed in ROM).

  The requirement to provide Installation Information does not include a
requirement to continue to provide support service, warranty, or updates
for a work that has been modified or installed by the recipient, or for
the User Product in which it has been modified or installed.  Access to a
network may be denied when the modification itself materially and
adversely affects the operation of the network or violates the rules and
protocols for communication across the network.

  Corresponding Source conveyed, and Installation Information provided,
in accord with this section must be in a format that is publicly
documented (and with an implementation available to the public in
source code form), and must require no special password or key for
unpacking, reading or copying.

  7. Additional Terms.

  "Additional permissions" are terms that supplement the terms of this
License by making exceptions from one or more of its conditions.
Additional permissions that are applicable to the entire Program shall
be treated as though they were included in this License, to the extent
that they are valid under applicable law.  If additional permissions
apply only to part of the Program, that part may be used separately
under those permissions, but the entire Program remains governed by
this License without regard to the additional permissions.

  When you convey a copy of a covered work, you may at your option
remove any additional permissions from that copy, or from any part of
it.  (Additional permissions may be written to require their own
removal in certain cases when you modify the work.)  You may place
additional permissions on material, added by you to a covered work,
for which you have or can give appropriate copyright permission.

  Notwithstanding any other provision of this License, for material you
add to a covered work, you may (if authorized by the copyright holders of
that material) supplement the terms of this License with terms:

    a) Disclaiming warranty or limiting liability differently from the
    terms of sections 15 and 16 of this License; or

    b) Requiring preservation of specified reasonable legal notices or
    author attributions in that material or in the Appropriate Legal
    Notices displayed by works containing it; or

    c) Prohibiting misrepresentation of the origin of that material, or
    requiring that modified versions of such material be marked in
    reasonable ways as different from the original version; or

    d) Limiting the use for publicity purposes of names of licensors or
    authors of the material; or

    e) Declining to grant rights under trademark law for use of some
    trade names, trademarks, or service marks; or

    f) Requiring indemnification of licensors and authors of that
    material by anyone who conveys the material (or modified versions of
    it) with contractual assumptions of liability to the recipient, for
    any liability that these contractual assumptions directly impose on
    those licensors and authors.

  All other non-permissive additional terms are considered "further
restrictions" within the meaning of section 10.  If the Program as you
received it, or any part of it, contains a notice stating that it is
governed by this License along with a term that is a further
restriction, you may remove that term.  If a license document contains
a further restriction but permits relicensing or conveying under this
License, you may add to a covered work material governed by the terms
of that license document, provided that the further restriction does
not survive such relicensing or conveying.

  If you add terms to a covered work in accord with this section, you
must place, in the relevant source files, a statement of the
additional terms that apply to those files, or a notice indicating
where to find the applicable terms.

  Additional terms, permissive or non-permissive, may be stated in the
form of a separately written license, or stated as exceptions;
the above requirements apply either way.

  8. Termination.

  You may not propagate or modify a covered work except as expressly
provided under this License.  Any attempt otherwise to propagate or
modify it is void, and will automatically terminate your rights under
this License (including any patent licenses granted under the third
paragraph of section 11).

  However, if you cease all violation of this License, then your
license from a particular copyright holder is reinstated (a)
provisionally, unless and until the copyright holder explicitly and
finally terminates your license, and (b) permanently, if the copyright
holder fails to notify you of the violation by some reasonable means
prior to 60 days after the cessation.

  Moreover, your license from a particular copyright holder is
reinstated permanently if the copyright holder notifies you of the
violation by some reasonable means, this is the first time you have
received notice of violation of this License (for any work) from that
copyright holder, and you cure the violation prior to 30 days after
your receipt of the notice.

  Termination of your rights under this section does not terminate the
licenses of parties who have received copies or rights from you under
this License.  If your rights have been terminated and not permanently
reinstated, you do not qualify to receive new licenses for the same
material under section 10.

  9. Acceptance Not Required for Having Copies.

  You are not required to accept this License in order to receive or
run a copy of the Program.  Ancillary propagation of a covered work
occurring solely as a consequence of using peer-to-peer transmission
to receive a copy likewise does not require acceptance.  However,
nothing other than this License grants you permission to propagate or
modify any covered work.  These actions infringe copyright if you do
not accept this License.  Therefore, by modifying or propagating a
covered work, you indicate your acceptance of this License to do so.

  10. Automatic Licensing of Downstream Recipients.

  Each time you convey a covered work, the recipient automatically
receives a license from the original licensors, to run, modify and
propagate that work, subject to this License.  You are not responsible
for enforcing compliance by third parties with this License.

  An "entity transaction" is a transaction transferring control of an
organization, or substantially all assets of one, or subdividing an
organization, or merging organizations.  If propagation of a covered
work results from an entity transaction, each party to that
transaction who receives a copy of the work also receives whatever
licenses to the work the party's predecessor in interest had or could
give under the previous paragraph, plus a right to possession of the
Corresponding Source of the work from the predecessor in interest, if
the predecessor has it or can get it with reasonable efforts.

  You may not impose any further restrictions on the exercise of the
rights granted or affirmed under this License.  For example, you may
not impose a license fee, royalty, or other charge for exercise of
rights granted under this License, and you may not initiate litigation
(including a cross-claim or counterclaim in a lawsuit) alleging that
any patent claim is infringed by making, using, selling, offering for
sale, or importing the Program or any portion of it.

  11. Patents.

  A "contributor" is a copyright holder who authorizes use under this
License of the Program or a work on which the Program is based.  The
work thus licensed is called the contributor's "contributor version".

  A contributor's "essential patent claims" are all patent claims
owned or controlled by the contributor, whether already acquired or
hereafter acquired, that would be infringed by some manner, permitted
by this License, of making, using, or selling its contributor version,
but do not include claims that would be infringed only as a
consequence of further modification of the contributor version.  For
purposes of this definition, "control" includes the right to grant
patent sublicenses in a manner consistent with the requirements of
this License.

  Each contributor grants you a non-exclusive, worldwide, royalty-free
patent license under the contributor's essential patent claims, to
make, use, sell, offer for sale, import and otherwise run, modify and
propagate the contents of its contributor version.

  In the following three paragraphs, a "patent license" is any express
agreement or commitment, however denominated, not to enforce a patent
(such as an express permission to practice a patent or covenant not to
sue for patent infringement).  To "grant" such a patent license to a
party means to make such an agreement or commitment not to enforce a
patent against the party.

  If you convey a covered work, knowingly relying on a patent license,
and the Corresponding Source of the work is not available for anyone
to copy, free of charge and under the terms of this License, through a
publicly available network server or other readily accessible means,
then you must either (1) cause the Corresponding Source to be so
available, or (2) arrange to deprive yourself of the benefit of the
patent license for this particular work, or (3) arrange, in a manner
consistent with the requirements of this License, to extend the patent
license to downstream recipients.  "Knowingly relying" means you have
actual knowledge that, but for the patent license, your conveying the
covered work in a country, or your recipient's use of the covered work
in a country, would infringe one or more identifiable patents in that
country that you have reason to believe are valid.

  If, pursuant to or in connection with a single transaction or
arrangement, you convey, or propagate by procuring conveyance of, a
covered work, and grant a patent license to some of the parties
receiving the covered work authorizing them to use, propagate, modify
or convey a specific copy of the covered work, then the patent license
you grant is automatically extended to all recipients of the covered
work and works based on it.

  A patent license is "discriminatory" if it does not include within
the scope of its coverage, prohibits the exercise of, or is
conditioned on the non-exercise of one or more of the rights that are
specifically granted under this License.  You may not convey a covered
work if you are a party to an arrangement with a third party that is
in the business of distributing software, under which you make payment
to the third party based on the extent of your activity of conveying
the work, and under which the third party grants, to any of the
parties who would receive the covered work from you, a discriminatory
patent license (a) in connection with copies of the covered work
conveyed by you (or copies made from those copies), or (b) primarily
for and in connection with specific products or compilations that
contain the covered work, unless you entered into that arrangement,
or that patent license was granted, prior to 28 March 2007.

  Nothing in this License shall be construed as excluding or limiting
any implied license or other defenses to infringement that may
otherwise be available to you under applicable patent law.

  12. No Surrender of Others' Freedom.

  If conditions are imposed on you (whether by court order, agreement or
otherwise) that contradict the conditions of this License, they do not
excuse you from the conditions of this License.  If you cannot convey a
covered work so as to satisfy simultaneously your obligations under this
License and any other pertinent obligations, then as a consequence you may
not convey it at all.  For example, if you agree to terms that obligate you
to collect a royalty for further conveying from those to whom you convey
the Program, the only way you could satisfy both those terms and this
License would be to refrain entirely from conveying the Program.

  13. Remote Network Interaction; Use with the GNU General Public License.

  Notwithstanding any other provision of this License, if you modify the
Program, your modified version must prominently offer all users
interacting with it remotely through a computer network (if your version
supports such interaction) an opportunity to receive the Corresponding
Source of your version by providing access to the Corresponding Source
from a network server at no charge, through some standard or customary
means of facilitating copying of software.  This Corresponding Source
shall include the Corresponding Source for any work covered by version 3
of the GNU General Public License that is incorporated pursuant to the
following paragraph.

  Notwithstanding any other provision of this License, you have
permission to link or combine any covered work with a work licensed
under version 3 of the GNU General Public License into a single
combined work, and to convey the resulting work.  The terms of this
License will continue to apply to the part which is the covered work,
but the work with which it is combined will remain governed by version
3 of the GNU General Public License.

  14. Revised Versions of this License.

  The Free Software Foundation may publish revised and/or new versions of
the GNU Affero General Public License from time to time.  Such new versions
will be similar in spirit to the present version, but may differ in detail to
address new problems or concerns.

  Each version is given a distinguishing version number.  If the
Program specifies that a certain numbered version of the GNU Affero General
Public License "or any later version" applies to it, you have the
option of following the terms and conditions either of that numbered
version or of any later version published by the Free Software
Foundation.  If the Program does not specify a version number of the
GNU Affero General Public License, you may choose any version ever published
by the Free Software Foundation.

  If the Program specifies that a proxy can decide which future
versions of the GNU Affero General Public License can be used, that proxy's
public statement of acceptance of a version permanently authorizes you
to choose that version for the Program.

  Later license versions may give you additional or different
permissions.  However, no additional obligations are imposed on any
author or copyright holder as a result of your choosing to follow a
later version.

  15. Disclaimer of Warranty.

  THERE IS NO WARRANTY FOR THE PROGRAM, TO THE EXTENT PERMITTED BY
APPLICABLE LAW.  EXCEPT WHEN OTHERWISE STATED IN WRITING THE COPYRIGHT
HOLDERS AND/OR OTHER PARTIES PROVIDE THE PROGRAM "AS IS" WITHOUT WARRANTY
OF ANY KIND, EITHER EXPRESSED OR IMPLIED, INCLUDING, BUT NOT LIMITED TO,
THE IMPLIED WARRANTIES OF MERCHANTABILITY AND FITNESS FOR A PARTICULAR
PURPOSE.  THE ENTIRE RISK AS TO THE QUALITY AND PERFORMANCE OF THE PROGRAM
IS WITH YOU.  SHOULD THE PROGRAM PROVE DEFECTIVE, YOU ASSUME THE COST OF
ALL NECESSARY SERVICING, REPAIR OR CORRECTION.

  16. Limitation of Liability.

  IN NO EVENT UNLESS REQUIRED BY APPLICABLE LAW OR AGREED TO IN WRITING
WILL ANY COPYRIGHT HOLDER, OR ANY OTHER PARTY WHO MODIFIES AND/OR CONVEYS
THE PROGRAM AS PERMITTED ABOVE, BE LIABLE TO YOU FOR DAMAGES, INCLUDING ANY
GENERAL, SPECIAL, INCIDENTAL OR CONSEQUENTIAL DAMAGES ARISING OUT OF THE
USE OR INABILITY TO USE THE PROGRAM (INCLUDING BUT NOT LIMITED TO LOSS OF
DATA OR DATA BEING RENDERED INACCURATE OR LOSSES SUSTAINED BY YOU OR THIRD
PARTIES OR A FAILURE OF THE PROGRAM TO OPERATE WITH ANY OTHER PROGRAMS),
EVEN IF SUCH HOLDER OR OTHER PARTY HAS BEEN ADVISED OF THE POSSIBILITY OF
SUCH DAMAGES.

  17. Interpretation of Sections 15 and 16.

  If the disclaimer of warranty and limitation of liability provided
above cannot be given local legal effect according to their terms,
reviewing courts shall apply local law that most closely approximates
an absolute waiver of all civil liability in connection with the
Program, unless a warranty or assumption of liability accompanies a
copy of the Program in return for a fee.

                     END OF TERMS AND CONDITIONS

            How to Apply These Terms to Your New Programs

  If you develop a new program, and you want it to be of the greatest
possible use to the public, the best way to achieve this is to make it
free software which everyone can redistribute and change under these terms.

  To do so, attach the following notices to the program.  It is safest
to attach them to the start of each source file to most effectively
state the exclusion of warranty; and each file should have at least
the "copyright" line and a pointer to where the full notice is found.

    <one line to give the program's name and a brief idea of what it does.>
    Copyright (C) <year>  <name of author>

    This program is free software: you can redistribute it and/or modify
    it under the terms of the GNU Affero General Public License as published by
    the Free Software Foundation, either version 3 of the License, or
    (at your option) any later version.

    This program is distributed in the hope that it will be useful,
    but WITHOUT ANY WARRANTY; without even the implied warranty of
    MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
    GNU Affero General Public License for more details.

    You should have received a copy of the GNU Affero General Public License
    along with this program.  If not, see <https://www.gnu.org/licenses/>.

Also add information on how to contact you by electronic and paper mail.

  If your software can interact with users remotely through a computer
network, you should also make sure that it provides a way for users to
get its source.  For example, if your program is a web application, its
interface could display a "Source" link that leads users to an archive
of the code.  There are many ways you could offer source, and different
solutions will be better for different programs; see section 13 for the
specific requirements.

  You should also get your employer (if you work as a programmer) or school,
if any, to sign a "copyright disclaimer" for the program, if necessary.
For more information on this, and how to apply and follow the GNU AGPL, see
<https://www.gnu.org/licenses/>.
*/
date_default_timezone_set('Europe/Riga');
ini_set('display_errors', '0');
ini_set('log_errors', '1');

const CURRENCIES = ['EUR'=>2, 'USD'=>2, 'GBP'=>2, 'PLN'=>2, 'SEK'=>2, 'NOK'=>2, 'DKK'=>2,
    'CHF'=>2, 'CAD'=>2, 'AUD'=>2, 'CZK'=>2, 'UAH'=>2, 'RUB'=>2, 'JPY'=>0, 'BTC'=>8, 'ETH'=>8];
const TYPES = ['expense', 'income', 'transfer'];
const COLORS = ['brand', 'sky', 'orange', 'violet', 'pink', 'red', 'teal', 'gold'];
const PERIODS = ['once', 'weekly', 'monthly', 'yearly'];
const MAX_STORE = 35_000_000;
const APP_RELEASE = 'v1.4.0';
const APP_ICON_VERSION = 2;
const REMEMBER_LIFETIME = 30 * 86400;
const APP_LANGUAGES = ['en','ru','lv'];
const REPORT_CARDS = ['summary','comparison','cashFlow','balance','heatmap','labels','categories'];
const REPORT_CARDS_VERSION = 2;
const REPORT_PERIODS = [
    'week'=>'This week', 'lastWeek'=>'Previous week', 'month'=>'This month', 'lastMonth'=>'Previous month',
    'quarter'=>'This quarter', 'lastQuarter'=>'Previous quarter', 'year'=>'This year', 'lastYear'=>'Previous year',
    'days7'=>'Last 7 days', 'days14'=>'Last 14 days', 'days30'=>'Last 30 days',
    'days90'=>'Last 90 days', 'days365'=>'Last 365 days', 'all'=>'All time',
];

const BUILTIN_CATEGORIES = [
    'food'=>['Продукты','Groceries','expense','teal','basket'],
    'dining'=>['Кафе','Dining','expense','orange','cup'],
    'transport'=>['Транспорт','Transport','expense','sky','car'],
    'home'=>['Дом','Home expenses','expense','violet','home'],
    'shopping'=>['Покупки','Shopping','expense','pink','bag'],
    'health'=>['Здоровье','Health','expense','red','heart'],
    'fun'=>['Досуг','Entertainment','expense','gold','spark'],
    'pay'=>['Зарплата','Salary','income','brand','wallet'],
    'other'=>['Прочее','Other','both','sky','tag'],
];
const LATVIAN_CATEGORIES = [
    'food'=>'Pārtika', 'dining'=>'Ēšana ārpus mājām', 'transport'=>'Transports', 'home'=>'Mājokļa izdevumi',
    'shopping'=>'Iepirkšanās', 'health'=>'Veselība', 'fun'=>'Izklaide', 'pay'=>'Alga', 'other'=>'Citi',
];
const CATEGORY_ICONS = [
    'tag'=>'Label', 'basket'=>'Groceries', 'cup'=>'Dining', 'car'=>'Transport', 'home'=>'Home expenses',
    'bag'=>'Shopping', 'heart'=>'Health', 'spark'=>'Entertainment', 'wallet'=>'Money', 'card'=>'Card',
    'plane'=>'Travel', 'gift'=>'Gifts', 'leaf'=>'Miscellaneous',
    'bolt'=>'Electricity', 'droplet'=>'Water', 'phone'=>'Phone and internet', 'subscription'=>'Subscriptions',
    'cutlery'=>'Restaurants', 'wrench'=>'Repairs', 'paw'=>'Pets', 'family'=>'Family and children',
    'book'=>'Education', 'pill'=>'Pharmacy', 'dumbbell'=>'Fitness', 'shirt'=>'Clothing', 'briefcase'=>'Work',
    'train'=>'Public transport', 'fuel'=>'Fuel', 'bike'=>'Cycling', 'devices'=>'Electronics',
    'shield'=>'Insurance', 'receipt'=>'Taxes and fees', 'savings'=>'Savings',
];

function language(): string
{
    static $language;
    if ($language !== null) {
        return $language;
    }
    $requested = $_GET['lang'] ?? null;
    if (in_array($requested, APP_LANGUAGES, true)) {
        setcookie('mm_language', $requested, [
            'expires'=>time() + 31536000, 'path'=>'/', 'httponly'=>true, 'samesite'=>'Lax',
            'secure'=>!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        ]);
        return $language = $requested;
    }
    $saved = $_COOKIE['mm_language'] ?? '';
    return $language = in_array($saved, APP_LANGUAGES, true) ? $saved : 'en';
}

function message(string $russian): string
{
    $language = language();
    if ($language === 'ru') {
        return $russian;
    }
    static $english = [
        'Хранилище заполнено. Освободите место, удалив ненужные фотографии.' => 'Storage is full. Remove unnecessary receipt photos to free up space.',
        'Проверьте длину и формат полей.' => 'Check the field lengths and formats.',
        'Укажите корректную дату.' => 'Enter a valid date.',
        'Проверьте сумму и число знаков после запятой.' => 'Check the amount and its decimal places.',
        'Введите сумму в допустимом диапазоне.' => 'Enter an amount within the supported range.',
        'Фото чека должно быть в формате JPEG.' => 'The receipt photo must be a JPEG.',
        'Выберите доступный кошелёк.' => 'Choose an available wallet.',
        'Укажите тип операции.' => 'Choose a transaction type.',
        'Операция недоступна для гостя.' => 'This transaction is unavailable to guests.',
        'Выберите другой кошелёк для перевода.' => 'Choose a different destination wallet.',
        'Выберите категорию операции.' => 'Choose a transaction category.',
        'Неверный идентификатор.' => 'Invalid ID.',
        'Введите название кошелька.' => 'Enter a wallet name.',
        'Выберите валюту.' => 'Choose a currency.',
        'Выберите тип кошелька.' => 'Choose a wallet type.',
        'Выберите цвет.' => 'Choose a colour.',
        'Введите название категории.' => 'Enter a category name.',
        'Выберите тип категории.' => 'Choose a category type.',
        'Выберите значок.' => 'Choose an icon.',
        'Введите название бюджета.' => 'Enter a budget name.',
        'Проверьте параметры бюджета.' => 'Check the budget settings.',
        'Выберите кошельки бюджета.' => 'Choose the budget wallets.',
        'Выберите категории расходов.' => 'Choose expense categories.',
        'Укажите валюту бюджета.' => 'Choose the budget currency.',
        'Укажите период бюджета.' => 'Choose a budget period.',
        'Дата окончания должна быть позже начала.' => 'The end date must be on or after the start date.',
        'Выберите основную валюту.' => 'Choose a base currency.',
        'Выберите тему.' => 'Choose a theme.',
        'Выберите цвет акцента.' => 'Choose an accent colour.',
        'Проверьте список курсов.' => 'Check the exchange-rate list.',
        'Проверьте валютный курс.' => 'Check the exchange rate.',
        'В копии повреждена операция.' => 'The backup contains a damaged transaction.',
        'В копии повреждены метки операции.' => 'The backup contains invalid transaction labels.',
        'В копии повреждён перевод.' => 'The backup contains a damaged transfer.',
        'Выберите JSON-копию Money Manager.' => 'Choose a Money Manager JSON backup.',
        'В копии отсутствует обязательный раздел.' => 'The backup is missing a required section.',
        'В копии есть повреждённая запись.' => 'The backup contains a damaged entry.',
        'В копии отсутствует категория «Прочее».' => 'The backup is missing the Other category.',
        'Неверная валюта в копии.' => 'Invalid currency in the backup.',
        'В копии повреждён бюджет.' => 'The backup contains a damaged budget.',
        'В копии повреждён план.' => 'The backup contains a damaged schedule.',
        'Неверный период в копии.' => 'Invalid period in the backup.',
        'В одном файле должно быть до 5 000 операций.' => 'Each file must contain between 1 and 5,000 transactions.',
        'Некорректная запись.' => 'Invalid entry.',
        'Сумма должна отличаться от нуля.' => 'The amount must be non-zero.',
        'Валюта строки должна совпадать с валютой кошелька.' => 'The row currency must match the wallet currency.',
        'Укажите вид дохода или расхода.' => 'Choose income or expense.',
        'Строка ' => 'Row ',
        'Раздел доступен владельцу.' => 'This section is available to the owner.',
        'У вас нет доступа к операции.' => 'You do not have access to this transaction.',
        'Операция уже удалена.' => 'The transaction has already been deleted.',
        'Выберите расход и доход для перевода.' => 'Select an expense and an income entry for the transfer.',
        'Обновите список операций.' => 'Refresh the transaction list.',
        'Выберите один расход и один доход.' => 'Choose one expense and one income entry.',
        'Для объединения нужны два разных кошелька и одна дата.' => 'The entries must have the same date and belong to different wallets.',
        'Для запланированных операций измените исходный план.' => 'Edit the original schedule for recurring transactions.',
        'У переводов в одной валюте суммы должны совпадать.' => 'The amounts must match for transfers in the same currency.',
        'Сначала отсоедините одно из двух фото.' => 'Remove one of the two photos first.',
        'Сократите заметки или список меток.' => 'Shorten the notes or label list.',
        'Выберите операции.' => 'Select transactions.',
        'Выберите действие.' => 'Choose an action.',
        'Категория должна подходить всем выбранным операциям.' => 'The category must apply to all selected transactions.',
        'Введите одну метку.' => 'Enter a single label.',
        'Список меток слишком длинный.' => 'The label list is too long.',
        'Кошелёк уже удалён.' => 'The wallet has already been deleted.',
        'В кошельке есть операции или планы. Создайте новый кошелёк для другой валюты.' => 'This wallet has transactions or schedules. Create a new wallet for another currency.',
        'В кошельке есть бюджет. Удалите или перенесите его.' => 'This wallet has a budget. Remove it or move it first.',
        'Сначала остановите запланированные операции этого кошелька.' => 'Pause this wallet’s scheduled transactions first.',
        'Категория уже удалена.' => 'The category has already been deleted.',
        'Категория «Прочее» подходит всем операциям.' => 'The Other category must support both income and expenses.',
        'Категория используется в других типах операций.' => 'The category is in use by another transaction type.',
        'Категория используется в бюджете.' => 'The category is in use by a budget.',
        'Выберите повторение.' => 'Choose a recurrence.',
        'Введите имя участника или название доступа.' => 'Enter a guest name or access label.',
        'Копия содержит повреждённые записи.' => 'The backup contains damaged entries.',
        'Неизвестное действие.' => 'Unknown action.',
        'Выберите фото чека.' => 'Choose a receipt photo.',
        'Распознавание чека временно недоступно.' => 'Receipt recognition is temporarily unavailable.',
        'Сессия истекла. Обновите страницу.' => 'Your session expired. Reload the page.',
        'Файл слишком большой.' => 'The file is too large.',
        'Проверьте формат запроса.' => 'Check the request format.',
        'Метод недоступен.' => 'Method not allowed.',
        'Пароль должен содержать минимум 10 символов.' => 'Use at least 10 characters for your password.',
        'Слишком много попыток. Повторите вход через несколько минут.' => 'Too many attempts. Try signing in again in a few minutes.',
        'Неверный пароль.' => 'Incorrect password.',
        'Ссылка доступа недействительна или отозвана.' => 'The access link is invalid or has been revoked.',
        'Войдите в приложение.' => 'Sign in to Money Manager.',
        'Данные изменились на другом экране. Обновите страницу и повторите.' => 'Data changed on another device. Reload the page and try again.',
        'Текущий пароль неверен.' => 'The current password is incorrect.',
        'Фото чека недоступно.' => 'The receipt photo is unavailable.',
        'Не удалось прочитать JSON.' => 'Could not read the JSON.',
        'Хранилище недоступно. Проверьте путь MONEY_MANAGER_DATA и права записи на сервере.' => 'Storage is unavailable. Check MONEY_MANAGER_DATA and the server’s write permissions.',
        'Загрузка…' => 'Loading…',
        'Основная навигация' => 'Main navigation',
        'Название приложения должно содержать не более 60 символов в одной строке.' => 'Enter an app name of up to 60 characters on one line.',
        'Список категорий изменился. Обновите страницу и повторите.' => 'The category list changed. Reload the page and try again.',
        'Проверьте список карточек статистики.' => 'Check the list of statistics cards.',
        'Выберите начальный период статистики.' => 'Choose a default statistics period.',
        'Метка больше не используется.' => 'This label is no longer in use.',
        'Выберите права доступа по ссылке.' => 'Choose the link permissions.',
        'Доступ по ссылке разрешён только для просмотра.' => 'This link allows viewing only.',
        'Используйте от 3 до 40 латинских букв, цифр, точек, дефисов или подчёркиваний для логина.' => 'Use 3 to 40 letters, numbers, dots, hyphens, or underscores for your username.',
        'Введите имя длиной до 64 символов.' => 'Enter a name of up to 64 characters.',
        'Этот логин уже занят.' => 'This username is already taken.',
        'Неверный логин или пароль.' => 'Incorrect username or password.',
        'Этот кошелёк уже принадлежит вам.' => 'You already own this wallet.',
        'Общий кошелёк недоступен.' => 'This shared wallet is unavailable.',
        'Аккаунт изменился. Обновите страницу.' => 'The account changed. Reload the page.',
        'Хранилище аккаунтов заполнено.' => 'The account registry is full.',
        'Запоминание входа доступно по HTTPS.' => 'Remembering sign-in requires HTTPS.',
        'Укажите, открыт ли доступ к аккаунтам.' => 'Choose whether other accounts can access the app.',
        'Режим аккаунтов изменился. Обновите страницу.' => 'Account mode has changed. Reload the page.',
        'Раздел доступен только администратору.' => 'This section is only available to the administrator.',
        'Выберите аккаунт для удаления.' => 'Choose an account to delete.',
        'Выберите аккаунт пользователя для смены пароля.' => 'Choose a user account to reset the password.',
        'Введённые пароли не совпадают.' => 'The new passwords do not match.',
        'Регистрация сейчас закрыта.' => 'Registration is currently closed.',
        'Общие аккаунты сейчас отключены.' => 'Multi-account access is currently off.',
    ];
    static $latvian = [
        'Хранилище заполнено. Освободите место, удалив ненужные фотографии.' => 'Krātuve ir pilna. Izdzēsiet nevajadzīgos čeku fotoattēlus, lai atbrīvotu vietu.',
        'Проверьте длину и формат полей.' => 'Pārbaudiet lauku garumu un formātu.',
        'Укажите корректную дату.' => 'Ievadiet derīgu datumu.',
        'Проверьте сумму и число знаков после запятой.' => 'Pārbaudiet summu un ciparu skaitu aiz komata.',
        'Введите сумму в допустимом диапазоне.' => 'Ievadiet summu atļautajā diapazonā.',
        'Фото чека должно быть в формате JPEG.' => 'Čeka fotoattēlam jābūt JPEG formātā.',
        'Выберите доступный кошелёк.' => 'Izvēlieties pieejamu maku.',
        'Укажите тип операции.' => 'Izvēlieties darījuma veidu.',
        'Операция недоступна для гостя.' => 'Šis darījums viesiem nav pieejams.',
        'Выберите другой кошелёк для перевода.' => 'Pārskaitījumam izvēlieties citu saņēmēja maku.',
        'Выберите категорию операции.' => 'Izvēlieties darījuma kategoriju.',
        'Неверный идентификатор.' => 'Nederīgs identifikators.',
        'Введите название кошелька.' => 'Ievadiet maka nosaukumu.',
        'Выберите валюту.' => 'Izvēlieties valūtu.',
        'Выберите тип кошелька.' => 'Izvēlieties maka veidu.',
        'Выберите цвет.' => 'Izvēlieties krāsu.',
        'Введите название категории.' => 'Ievadiet kategorijas nosaukumu.',
        'Выберите тип категории.' => 'Izvēlieties kategorijas veidu.',
        'Выберите значок.' => 'Izvēlieties ikonu.',
        'Введите название бюджета.' => 'Ievadiet budžeta nosaukumu.',
        'Проверьте параметры бюджета.' => 'Pārbaudiet budžeta iestatījumus.',
        'Выберите кошельки бюджета.' => 'Izvēlieties budžeta makus.',
        'Выберите категории расходов.' => 'Izvēlieties izdevumu kategorijas.',
        'Укажите валюту бюджета.' => 'Izvēlieties budžeta valūtu.',
        'Укажите период бюджета.' => 'Izvēlieties budžeta periodu.',
        'Дата окончания должна быть позже начала.' => 'Beigu datums nedrīkst būt pirms sākuma datuma.',
        'Выберите основную валюту.' => 'Izvēlieties pamatvalūtu.',
        'Выберите тему.' => 'Izvēlieties tēmu.',
        'Выберите цвет акцента.' => 'Izvēlieties akcenta krāsu.',
        'Проверьте список курсов.' => 'Pārbaudiet valūtu kursu sarakstu.',
        'Проверьте валютный курс.' => 'Pārbaudiet valūtas kursu.',
        'В копии повреждена операция.' => 'Rezerves kopijā ir bojāts darījums.',
        'В копии повреждены метки операции.' => 'Rezerves kopijā ir nederīgas darījuma atzīmes.',
        'В копии повреждён перевод.' => 'Rezerves kopijā ir bojāts pārskaitījums.',
        'Выберите JSON-копию Money Manager.' => 'Izvēlieties Money Manager JSON rezerves kopiju.',
        'В копии отсутствует обязательный раздел.' => 'Rezerves kopijā trūkst obligātas sadaļas.',
        'В копии есть повреждённая запись.' => 'Rezerves kopijā ir bojāts ieraksts.',
        'В копии отсутствует категория «Прочее».' => 'Rezerves kopijā trūkst kategorijas “Citi”.',
        'Неверная валюта в копии.' => 'Rezerves kopijā ir nederīga valūta.',
        'В копии повреждён бюджет.' => 'Rezerves kopijā ir bojāts budžets.',
        'В копии повреждён план.' => 'Rezerves kopijā ir bojāts plānotais maksājums.',
        'Неверный период в копии.' => 'Rezerves kopijā ir nederīgs periods.',
        'В одном файле должно быть до 5 000 операций.' => 'Katrā failā jābūt no 1 līdz 5000 darījumiem.',
        'Некорректная запись.' => 'Nederīgs ieraksts.',
        'Сумма должна отличаться от нуля.' => 'Summa nedrīkst būt nulle.',
        'Валюта строки должна совпадать с валютой кошелька.' => 'Rindas valūtai jāsakrīt ar maka valūtu.',
        'Укажите вид дохода или расхода.' => 'Izvēlieties ienākumu vai izdevumu.',
        'Строка ' => 'Rinda ',
        'Раздел доступен владельцу.' => 'Šī sadaļa ir pieejama īpašniekam.',
        'У вас нет доступа к операции.' => 'Jums nav piekļuves šim darījumam.',
        'Операция уже удалена.' => 'Darījums jau ir dzēsts.',
        'Выберите расход и доход для перевода.' => 'Atlasiet vienu izdevumu un vienu ienākumu, lai izveidotu pārskaitījumu.',
        'Обновите список операций.' => 'Atjauniniet darījumu sarakstu.',
        'Выберите один расход и один доход.' => 'Izvēlieties vienu izdevumu un vienu ienākumu.',
        'Для объединения нужны два разных кошелька и одна дата.' => 'Ierakstiem jābūt vienā datumā un dažādos makos.',
        'Для запланированных операций измените исходный план.' => 'Atkārtotiem darījumiem labojiet sākotnējo plānoto maksājumu.',
        'У переводов в одной валюте суммы должны совпадать.' => 'Pārskaitījumiem vienā valūtā summām jāsakrīt.',
        'Сначала отсоедините одно из двух фото.' => 'Vispirms noņemiet vienu no abiem fotoattēliem.',
        'Сократите заметки или список меток.' => 'Saīsiniet piezīmes vai atzīmju sarakstu.',
        'Выберите операции.' => 'Atlasiet darījumus.',
        'Выберите действие.' => 'Izvēlieties darbību.',
        'Категория должна подходить всем выбранным операциям.' => 'Kategorijai jāatbilst visiem atlasītajiem darījumiem.',
        'Введите одну метку.' => 'Ievadiet vienu atzīmi.',
        'Список меток слишком длинный.' => 'Atzīmju saraksts ir pārāk garš.',
        'Кошелёк уже удалён.' => 'Maks jau ir dzēsts.',
        'В кошельке есть операции или планы. Создайте новый кошелёк для другой валюты.' => 'Makā ir darījumi vai plānoti maksājumi. Citai valūtai izveidojiet jaunu maku.',
        'В кошельке есть бюджет. Удалите или перенесите его.' => 'Šim makam ir budžets. Vispirms pārvietojiet vai dzēsiet to.',
        'Сначала остановите запланированные операции этого кошелька.' => 'Vispirms apturiet šī maka plānotos darījumus.',
        'Категория уже удалена.' => 'Kategorija jau ir dzēsta.',
        'Категория «Прочее» подходит всем операциям.' => 'Kategorijai “Citi” jābūt pieejamai gan ienākumiem, gan izdevumiem.',
        'Категория используется в других типах операций.' => 'Kategorija tiek izmantota cita veida darījumiem.',
        'Категория используется в бюджете.' => 'Kategorija tiek izmantota budžetā.',
        'Выберите повторение.' => 'Izvēlieties atkārtošanās biežumu.',
        'Введите имя участника или название доступа.' => 'Ievadiet viesa vārdu vai piekļuves nosaukumu.',
        'Копия содержит повреждённые записи.' => 'Rezerves kopijā ir bojāti ieraksti.',
        'Неизвестное действие.' => 'Nezināma darbība.',
        'Выберите фото чека.' => 'Izvēlieties čeka fotoattēlu.',
        'Распознавание чека временно недоступно.' => 'Čeku atpazīšana īslaicīgi nav pieejama.',
        'Сессия истекла. Обновите страницу.' => 'Sesija ir beigusies. Pārlādējiet lapu.',
        'Файл слишком большой.' => 'Fails ir pārāk liels.',
        'Проверьте формат запроса.' => 'Pārbaudiet pieprasījuma formātu.',
        'Метод недоступен.' => 'Metode nav atļauta.',
        'Пароль должен содержать минимум 10 символов.' => 'Parolei jābūt vismaz 10 rakstzīmēm.',
        'Слишком много попыток. Повторите вход через несколько минут.' => 'Pārāk daudz mēģinājumu. Mēģiniet pierakstīties vēlreiz pēc dažām minūtēm.',
        'Неверный пароль.' => 'Nepareiza parole.',
        'Ссылка доступа недействительна или отозвана.' => 'Piekļuves saite nav derīga vai ir atsaukta.',
        'Войдите в приложение.' => 'Pierakstieties Money Manager.',
        'Данные изменились на другом экране. Обновите страницу и повторите.' => 'Dati mainīti citā ierīcē. Pārlādējiet lapu un mēģiniet vēlreiz.',
        'Текущий пароль неверен.' => 'Pašreizējā parole nav pareiza.',
        'Фото чека недоступно.' => 'Čeka fotoattēls nav pieejams.',
        'Не удалось прочитать JSON.' => 'Neizdevās nolasīt JSON datus.',
        'Хранилище недоступно. Проверьте путь MONEY_MANAGER_DATA и права записи на сервере.' => 'Krātuve nav pieejama. Pārbaudiet MONEY_MANAGER_DATA ceļu un rakstīšanas atļaujas serverī.',
        'Загрузка…' => 'Ielādē…',
        'Основная навигация' => 'Galvenā navigācija',
        'Название приложения должно содержать не более 60 символов в одной строке.' => 'Ievadiet lietotnes nosaukumu vienā rindā, nepārsniedzot 60 rakstzīmes.',
        'Список категорий изменился. Обновите страницу и повторите.' => 'Kategoriju saraksts ir mainījies. Pārlādējiet lapu un mēģiniet vēlreiz.',
        'Проверьте список карточек статистики.' => 'Pārbaudiet statistikas kartīšu sarakstu.',
        'Выберите начальный период статистики.' => 'Izvēlieties noklusējuma statistikas periodu.',
        'Метка больше не используется.' => 'Atzīme vairs netiek izmantota.',
        'Выберите права доступа по ссылке.' => 'Izvēlieties saites piekļuves tiesības.',
        'Доступ по ссылке разрешён только для просмотра.' => 'Šī saite nodrošina piekļuvi tikai skatīšanai.',
        'Используйте от 3 до 40 латинских букв, цифр, точек, дефисов или подчёркиваний для логина.' => 'Lietotājvārdam izmantojiet 3–40 latīņu burtus, ciparus, punktus, defises vai pasvītras.',
        'Введите имя длиной до 64 символов.' => 'Ievadiet vārdu līdz 64 rakstzīmēm.',
        'Этот логин уже занят.' => 'Šis lietotājvārds jau ir aizņemts.',
        'Неверный логин или пароль.' => 'Nepareizs lietotājvārds vai parole.',
        'Этот кошелёк уже принадлежит вам.' => 'Šis maks jau pieder jums.',
        'Общий кошелёк недоступен.' => 'Šis koplietotais maks nav pieejams.',
        'Аккаунт изменился. Обновите страницу.' => 'Konts ir mainījies. Pārlādējiet lapu.',
        'Хранилище аккаунтов заполнено.' => 'Kontu krātuve ir pilna.',
        'Запоминание входа доступно по HTTPS.' => 'Pierakstīšanās saglabāšanai nepieciešams HTTPS.',
        'Укажите, открыт ли доступ к аккаунтам.' => 'Norādiet, vai citi konti var piekļūt lietotnei.',
        'Режим аккаунтов изменился. Обновите страницу.' => 'Kontu režīms ir mainījies. Pārlādējiet lapu.',
        'Раздел доступен только администратору.' => 'Šī sadaļa ir pieejama tikai administratoram.',
        'Выберите аккаунт для удаления.' => 'Izvēlieties kontu, kuru dzēst.',
        'Выберите аккаунт пользователя для смены пароля.' => 'Izvēlieties lietotāja kontu, kura parole jāmaina.',
        'Введённые пароли не совпадают.' => 'Jaunās paroles nesakrīt.',
        'Регистрация сейчас закрыта.' => 'Reģistrācija pašlaik ir slēgta.',
        'Общие аккаунты сейчас отключены.' => 'Vairāku kontu piekļuve pašlaik ir izslēgta.',
    ];
    return ($language === 'lv' ? ($latvian[$russian] ?? null) : null) ?? $english[$russian] ?? $russian;
}

function categoryAliases(array $category): array
{
    $original = BUILTIN_CATEGORIES[$category['id']] ?? null;
    if ($original) {
        $names = ['ru'=>$original[0], 'en'=>$original[1], 'lv'=>LATVIAN_CATEGORIES[$category['id']]];
        if (in_array($category['name'], $names, true)) {
            return $names;
        }
    }
    return array_fill_keys(APP_LANGUAGES, $category['name']);
}

header('Content-Language: ' . language());
header('Cache-Control: no-store');
header('X-Robots-Tag: noindex');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: no-referrer');
header("Content-Security-Policy: default-src 'self'; script-src 'self' 'unsafe-inline'; style-src 'self' 'unsafe-inline'; img-src 'self' data: blob:; frame-ancestors 'none'; base-uri 'none'; form-action 'self'; object-src 'none'");
if (isset($_GET['source'])) {
    header('Content-Type: text/plain; charset=UTF-8');
    header('Content-Disposition: attachment; filename="wallet.php"');
    readfile(__FILE__);
    exit;
}
if (PHP_SAPI === 'cli-server' && !in_array(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), ['/', '/' . basename(__FILE__)], true)) {
    http_response_code(404);
    exit;
}

if (($_GET['manifest'] ?? '') === '1') {
    $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    if (!is_string($path) || preg_match('~^/(?!/)[A-Za-z0-9._/%-]*$~D', $path) !== 1) {
        http_response_code(400);
        exit;
    }
    header('Content-Type: application/manifest+json; charset=UTF-8');
    echo jsonText([
        'id'=>$path,
         'name'=>'MyWorld Money',
        'short_name'=>'MyWorld Money',
        'start_url'=>$path,
        'scope'=>$path,
        'display'=>'standalone',
        'background_color'=>'#000000',
        'theme_color'=>'#000000',
        'icons'=>[
            ['src'=>$path.'?app-icon=192&v='.APP_ICON_VERSION,'sizes'=>'192x192','type'=>'image/png','purpose'=>'any'],
            ['src'=>$path.'?app-icon=512&v='.APP_ICON_VERSION,'sizes'=>'512x512','type'=>'image/png','purpose'=>'any maskable'],
        ],
    ]);
    exit;
}

if (($_GET['app-startup'] ?? '') === '1') {
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    if (!in_array($method, ['GET', 'HEAD'], true)) {
        header('Allow: GET, HEAD');
        http_response_code(405);
        exit;
    }
    header('Content-Type: image/png');
    header('Cache-Control: public, max-age=86400');
    if ($method === 'GET') {
        $width = 1170;
        $height = 2532;
        $chunk = static function (string $type, string $data): string {
            return pack('N', strlen($data)) . $type . $data . pack('N', crc32($type . $data));
        };
        echo "\x89PNG\r\n\x1a\n"
            . $chunk('IHDR', pack('NNCCCCC', $width, $height, 8, 2, 0, 0, 0))
            . $chunk('IDAT', gzcompress(str_repeat("\x00", (1 + 3 * $width) * $height)))
            . $chunk('IEND', '');
    }
    exit;
}

if (isset($_GET['app-icon'])) {
    $icons = [
        32 => 'iVBORw0KGgoAAAANSUhEUgAAACAAAAAgCAIAAAD8GO2jAAAACXBIWXMAAA7EAAAOxAGVKw4bAAACm0lEQVRIx+1WS0wTURQ9bzpDhxmnLZ8WRUJdiB8sKxRMAAkbgyYSNUZc4MIYXeLGDZEVoolxY8LO6MoYGiN7NwZDlJUkRDREQ1CUaWxra4u00+lM57mYprY1Q1sCMTHc1Zz3Mu/cdz/nPuKsd2E7jcE22w5BSWOtNmp2s14fz4ulPVCTxsoHNRrQyiWo28tdHHG39oiEVODp4mzy2d1Q+GsxDSkq08aWquHHTbtctqU55d10IhnPlDy62sG09YoHOoTkmjFxbfXbompJwHJkZKrZ463y3w69eR6vKNadA46hsYZIQLtzbkVTaW7dxgt8DrSfkrouOGf8sRcPo5UmU/6o8gLjOyFGA1r+JQpy2NotApjxl+W7XWB6Bp19Q67G/VXmivnj4S7RMslONwsg9CVdDkHHGWnwlgfA0pzy4MoqgEhA0zXq8rCWfUAYAKC0vALnSNEHAGqgqPb+XaP9bV4f3zfkAsHMZGx5PrX1BMfPOo6elgDoKi2foIIQ5YJbUYdvdIPaRq7lWLWh0/mX61qKbn0OLo26zc4Q74VfPY1tvVxzfHaXs5NNV1EBgdkBZPOngTDFbVRAsBbWAbibORNGVrPaG5H1fPhD1gBE5AIIoGYPy3IkHtYt1bRzwHF5vGH6SWzqfth0R6qxZTJIxLKiLdXaAPyKZqHotNk4rEczhgEAAzfqTl6t9Y+FXucpcYGaBj+n2/ul1m4xIuvyJxUUqkLz6yet0LTyB2oqVZPUjEl7v3T+Zv3PYGZyLJjRrQdO0yH78KMmwcEsziYXptcTcaNk3AUH4+sVj/SIqYQxcV1eWUhtNNEAeLzc4KjnYKdQUXqX3ir+8dD35XSJkZkzdzO3r423C2UMfcX4+l4NWog82Xk6/v8EvwGNhfbIPvvNsQAAAABJRU5ErkJggg==',
        180 => 'iVBORw0KGgoAAAANSUhEUgAAALQAAAC0CAIAAACyr5FlAAAACXBIWXMAAA7EAAAOxAGVKw4bAAALYklEQVR42u2de3BU1R3Hz7133888Nu8EEhLBEIgkQWwJ+ABBBHUGC1RrW2oZfNRRrLUdRR11nDqOWqnFVkur4INpKz6woBaDqB0eMVYIqCGkhBAg2Wyym80+ss/76B/UFtt7l7sMc3f33u9n8t/d3Zw993Nev3v2/CinK48AIAaNKgCQA0AOADkA5ACQA0AOADkA5ACQA0AOACAHgBwAcgDIASAHgBwAcgDIASAHgBwAQA4AOQDkAJADQA4AOQDkAJADQA4AOQCAHAByAMgBIAeAHAByAMgBIAdQC7pcKSijo/JLdaW1BodLV1KtZ/RUblX0UG9iPMC5exPeE0k2KUCO80BJjaH+25bpV1grJhtt+YwKmmMszA8eTXTtHu9ujxw/FMvmolLZeYKx0UzPXGKffb1jYoOJUEStDPcn974V6NgWCnpZyCFDCws9d4Vz/sp8eyFDtEE8wu/eEti5yR/ycZBDkplX26//RZFDM1qcSSLKv/fC6K6X/TwPOb5JXonuew8XT51j1fgCYaAn/spaz0BPPCsWASaLKeOFqGsx37mhsvJCI1aPjkLdrCX2oJfLBj8yL8esax2r15WbrIi4fL2ANFCN82w6A33k04imh5Vr7yxcsKqATkeMwAg7OsCG/FwO3W+TlXJV6gvK9Wm9a/+O0MtrPVzmgiKZjHNc+aP8q1YXyHml38Me2hXu3hc51hmLBrnsmbKl0wyJ0UTXzDDVtZibFthKagxnfUfzVfZkQnj1QQ8RNNZzzLrG/v3HSumzrUuOdcbaXhzt2hPhWIGoiNpm87wf5DXOs1Fni+J88KL/r896NTTnmDjN9OOnyvTGVBXjG0i+9pBn6zrvcH9S4InK8LvZ/TvCh/dEKqYY84pT9d81M8zDx5PuowlNyGGy0Xf9ocJRKFkjgkDatwZfuNM9+M8EUTVjw2z720GOJbVNZpoRbyoURepnWw7uGh8f49Qvx/L7iqZ8yyJ1NRkX3nxyZPtzPpWNIylawtHPo/1fxRrmWg0mWmr9UjnF2LEtKAiqlqO22bxibXEKMzasGfz8/bDWlq/ek8kvPxmfscButIj7UVCmD/q4E18pGvxQNLpA0eT6e10p2tAra4cO740QTTJ0LPHbWweSMcnOYcnthSYbrVo5GuZYJ06T7Kje+53vQFuYaJiBnvim+4ekxg5bAXPpd52qlWPx7ZJRjZ6OyN82jBLNc/DD8N//PCZ1df7KfKlxJ7flqKo3Vk0V7zY4Vtj88LAgwA1CCNn6jDcwIr69w5rHXDTfpkI5Wpc5pQI+bS/5fQNJaHHGek0y6jVnuUNtctA0aVoornw0xH/02hicOJPOneFBiajXpBnm/FKdquSYMM1kdYqHyvfvCCkf3slyeE7Y80ZA6mp9q1VVckyeJRn16tgegg2ibYZNCBKVaVZXz1EvvpEn7OeyfAe2fCiK0Awl9ncunxbycf1fxtKqzPOOQqNX1VSj1ApWBWFynZ667Ka8S29wFort2GATQu+B6Lb1vnSbweG9kdpmkU7CVaU32+loiFdDz2G20VIPHt29Of9ojdFRq39dtvQeV6HEXh6dgZpyieWnmyrTXYVKVQ7NUMXVBgW+mhJyGK201A/UvCdzfgU7d4WzYa5VjkM3PVpscaQxxqSoHKnZfe7JUTRBcntcRrYpnF9al8kNaVscjNR6XqJyJB+zFVXpVSKHuskvS2PeVlCmy6GvBjkA5ACQA0AOADkA5ACQA0AOADkA5ACQAwDIASAHOA/otPzlS6oNi24tqGsx68S2mxz/IrZzk793fxRyaI762ZZbni1PcUbI9Mut0y6zvvHEyCd/0ugvJzQ6rFgczA9/WZr69BhCCEWRpT9zVUw2Qg4N0bzIJvOEZJ2Bkr/XC3KoYrYxMY0NuiXVesgBAOQAkANADgA5AOQAkANADgA5AOQA2iInn8rqjVRZndFsFzE7OMJ6jid4nDGmTTlmzLctu78oRRqKU93x1x7ynDoSx93V1rDStNC26ldlqROUVF5oXLOxsrTWgLurITmMFvqGB4spGUU22+gbHijG3dWQHDWNJmue3OOOai4yKXM2EuTICuSbQQhh9BTSkWIpCyAHgBwAcgDIASAHgBwAcgAAOQDkAFksx5iHlbrkmqDHPZCuHMM5VGmOyREJ8FI5Y4sqIYe0HNKVMx7gVCLHeIALesVNT2vXRciXRnNhk0IkJFmDwXQ+KujjUpaKS+crpPHiMunKUSbDlUJzjlOHxfdl1TWbKUruh/Qdio0Ny72pR9ojKbKgHfponOfk5pbr3Bk+56tnwiWFQx+Py6+0C2aKZ4EcdbPKJFtVSI4TXeJyFFbqy+rkHo2SjAubH/ZwSUFOA3398ZEUL/D0JbY/55PzTz97N3Tww1S3//3fjw70yNiSKJC3n/GODspNW2a00BdcLC7HyS6F8mkyJotJgX+jM1CzrhHPsx2P8N3tEZmf4z2Z7N0frZ5usuUzKfqMDXe7z5r/vPdAbMzDVjeajWbxFpKI8jte9L/9tFdImYaRY4XOtrAtn6mYYpTqBQMj7OuPD+95Iyi/xloW2VoW2UUv7dsa7OtUwg/K6cpTooNiqKf2TDJaaNGKe2Tx8WQ8vQSiBWU6s50R/bSwP70ut6TGIHpgnPtonE8nO6fRQotOIZNxYbg/7SnC3Rsr61rEe45Hrzk+ckKJxIkK7T7nOaFrd0Q0/Z2zSNe6zPnx5vQOZRt1s8R9fpZznr7zM7mLR3hZ44sMJl9iqWsWN2PoWEKxlJrKBcH2vCmZnH3xbQUWB8Jx/+U797qIxAi1962goFSWZuVuSfe+iFRnaHEyy+7DZvF/c+XN+RVTxCfpiZjw6TtBxUqiaHtte2lU6tLFS+wzF9thxoQG05KfFEpd3ftmQJnwVwbk6NgW8p4S7zwoitz0SEn1dJOWzXC4dLetL5M6HTUZE9o2+pUsj6JysEnhnXVeqat6E3XLb8pLJ2n0l2rWPOaOF8odLsklws5N/sAwq2SRFIpznLk0qG40SyUwN1roGVfaBnoSUh2MWimtNdzxfEW5dDxwuD/x6oOyAoA5LAch5Ojn0dlLnToDJeVH0wJ7Isr3fxHTiBkXzbOtXldWUC75mI3nyR/vcSsT28iwHLEwP9SXbFpol4onMjpqaqu1tsnc/2VcmYcIGZxkLL+/6Lo1Lqko7Wm2r/d99m5I+eJlQA7yddxp8sWWFK9xVepblznzSnRDfYlIkFeZFvZCZsHNBSsfL61pNKV+9HigLbzliZGMFFKh8LnYfyY3PlQs58x5niM9n0UOfBDu3hcZdScFPre7iroWU9NC+/TLraIx+/8dgv8Rfe7WAVbZqUYWyEEIo6dWPV3aeIVN/lvGPKynL+E9lQyN5tJwY7LSrip96SSDK53NTaeOxNevHsjgwJpJOU73H9fd5Vq4Kp+Ab3JwV3jjz4cy1Wdkcs5xJj0dkaCXq2+10DQFJwghAk8+etX/l8dGMmtGVshBCDnRFe/eG6ltMdvytH7cStjPvfKA5+PNY3wWTK2yQg5CyNgw2741RFGkutGk2S6kY3tow5pBqV1z2ptz/B8l1YarVue3XG1ndFpRRBBI977Ie8/7+g5mV9wv6+Q4TfFEw2U3OmcutltVPdAkonznzvHdWwLHOrMxQWmWynEag5lumGOpn21puNTqLFJPltPxAHekPdq9L3Lww7CSj+BVJcd/oBniLNJV1RtLa40OF1NSbWD0OTboDPXGx8d497HEya7Y6CDLsUL2lzk35ACZaZOoAgA5AOQAkANADgA5AOQAkANADgA5AOQAAHIAyAEgB4AcAHIAyAEgB4AcAHIAyAEA5ACQA0AOADkA5ACQA0AOADkA5ACQAwDIASAHgBwAcgDIASAHgBwAcgC18C9dBckJcRs7VwAAAABJRU5ErkJggg==',
        192 => 'iVBORw0KGgoAAAANSUhEUgAAAMAAAADACAIAAADdvvtQAAAACXBIWXMAAA7EAAAOxAGVKw4bAAAML0lEQVR42u2dfXAU5R3H9+Xu9t5fuLxeEpC8kBgElECiDQjFIo7yUgGtTItVGbW1iu2I7XR8mxEd36qlWB2BQacVRrTJUBHGUmqJYowBTMCAQEgCBJNcXi93ufe93e0ftCpyu3eb6r3t9/NvNjt7z352n+f329/zPKQly0oAMF4oNAGAQAACAQgEIBAAEAhAIACBAAQCAAIBCAQgEIBAAEAgAIEABAIQCAAIBCAQgEAAAgEIBAAEAhAIQCAAgQCAQAACAQgEIBAAEAhAIACBAAQCAAIBCAQgEIBAAAIBAIEABAIQCCgMVdpdsd5CO0o1RZVMfrHGaKPzShhancY3oPd0OOjlnZ3h7i+CPe0hzxAHgb4XHGXMjAWGqdcaCssZlYbMmCfY7vhaf54TBrvZtgbfsQO+jsOBtLh+MsU3W6HV5OybTLUrLJNnaBXVNfSfDTfWeT591+N3cxBoPKgZsmapeeEa2zefUaXh9/AN20cbtrv8Hh4CyaCyVr/id9m5l2kwSiUIwu/mdr401LTTA4FiY7DSyx/KqllmhjffouNwYNvj/UNfsqk1xtDqU2hs4ShjHthcMKVGD10uZYJDPetGU//Z8MBZFgJFYdp8w69eKzDbabgihkZHzbzeGGGFrtYgurCLmLfKunxdFq2WHZ+zISESFtJUCFpFaHTjyeV+9NZo3XODfAoMrFMiD7TgduvyddnxH3/ueLCrJdjZGnB2hd2DkcAYn65vFC1pnKAqrGAKy5kp1brJ07VxPkLXrrJqjdRfH+nHG4iYNt+w5g/58eQGPUNcY7374HuewW6WyETM2aqqRcbalZa84tjhpyAQu/40tO91l6IFKqxgHt5eFPOxC/r43X8ebqxzsyGBUACzbjQtWWuPJwH2l987D+0ZU+gg2mijH9xaqLfEGDW37PW++sue9oMBniMUQu/p8Cd1bpWGnDRVS9FST9e0eYbP9/vGRjglCvTTJ3OLr9JJHMCxwo71A7s2DocDAqEwuAhxssl/5mhw6lyDxECbosniq7RNOz0CrzCBZi4y3nSfXeKAsRHutbW9Rz/wKTluH+5h2xp8pVU6s1003DHbVRRNtDcHFCSQ1kDdvcGhM4k+WF4X9/LdPeeOBQnF4xvljuzzVs7Rm8QdmlipPfqB1+tKQkeWnIKyObdaJuSrJHquN37r7D0dgj1fPU6bH+yT8EOjJW+4Z0JSri0JAjF66vq7bBLR6TvPDJ5q9sObbzL0Jbvl130SKdNZN5riCf4zQaDalWaJyKutwddY54Yxl9LZGpDO+ly/xqYMgVZYxP7EhoQd6/vhihjvvzYskUS9cqEpZk4k7QWaMluXO1n0Tbvn1eG0KwpOJDxPvP30gMRIqGapKcMFmnmDSSJu//gddF4xONXs7zoiGpxWLcpogSiKmFItWutz8D1P0MdDEWkEnjjw9qjYXwvKGaONzliB7IXqnElqseDr0O4x+BEPn+/3iT1paoYsm63LWIEmVoomLQfOhr88hcRPXIT8/PEDvnE08vdBQuuBiioZ8Rg1A5POegs97zZLyUwdrYryQTQU4NsP+hvrPCG/7I67szVYJTKaLLqcyViB8sUzXV2tgQyz57Lp2ns2OMxZUiOSK641zL3V+up9PXIrnLpaRJsrrySh6cSEdmGWXFFf+zrDmWSPyU7fuzGGPRfInqi+d6NDo5VXy9vXJdpc1hxVxgqUXSRaITXck1FFhgtW20wT4o2G8oo11UvkTWPiWGF0ICIhZWYKxOilPr9nkkClVfJCobJZskMniRZjdFRmCqQc1DK7JDWTrstFQCAAgQAEAhAIQCAAIBCAQAACAQgEAAQCEAhAIACBAIiCCk1w0fNEkyUztYXl0atCh3vYk03+cFBAQ0GgKDjKmNXrcyUKtwmCGB2IbHus/2QTpu6jC7sYa47qgS0F0vZcOOwXLztKrtKhxSDQRSx/ODvOIlSVhlz1RI70ynMQSFmoGfLyH8hYHj+vWJPIumMIlPIjQQ0psVxaVLCiPgQCEAhAIACBAAQCAAIBCAQgEIBAAEAgAIFAypPe9UAURVQvMU+dazCKfEg/1xZsrHdn6haZEOj/Qmek7t3oKJVcmqlslm7uTyw71g8kd19IdGGpyOqn80rjWNiL0VOrn8qdNFWLmw2BvmbyDO20+YZ4fyRN3nS/HTcbAn1NaZWOlFMSOI5FCEEmC6RmKJnHowIVAgEIBCAQABAIQCAAgQAEAhAIAAgEIBCAQNLw4nuDSmwlBqK3mPimYDyfoQL1nhbdl1liM0MQvcXElweRaOf0FsjvFt1kz1GmgRPx4yhjxtHIaS+QU3xnXYkWiX6qrpDM46U29Q35eJczEv/ZBJ7oPxse3y+NSl9XWKZAmu/qVOkkUPcJ0btecY1e1qmOfegb7pVR6fzhW6PSg7OP33HHf7bWfV7PkNSD/vHf3DwX71qc4QD/6d89sn5+xdWizXX+i1DGCiTx2xxlGnuBjGFQOCi8+Wg/G4rrJrU1+BrrYtyhf7/paj8Y19KZg91s/fOD0sd0fBbY94Yrzt9S/8KQrLJ/Wk1W1ooK1J1YgWitPnHFwn4PP2elJWrARVKkd4TrbAnEf7aR3khbgy+vRGPJUomtWOgZ4v6xeaT+hSE+EkM1niNa9noFnsgv1Wi0lNir4tCesa3rnN6R2OOM9ubAwDm2sILRGemoxZM8J/R2hLc92t+y1yurGStrDXNusYj1rTtfHAqMJS4MIy1Z1kQKu/qp3JqlZrEn+6kfn+Misldh1ltonSH6LR9xsoLMxqRo0pYbfbLK2EhkHItEW3NVdDS/2TAv3Q+Kcc+G/OkLjFH/1HMq9Mwt3Ym8oYme1tPW4BMTKHuievZik9zRwIW44zsMPXhOkDW6islof+Q7PFtRJTNtvlGieRN8QxOdvmv70OcZFG3QxffbkVGUZsW6bJISVb9J/uOXZgJxrPDpLtE5ftYc1WLMvxHn6mVmialwJ5v8wz1shgtEEETDdpdE9DRvlUVuSK8Qsieqb34oS+KAf77uSvxVJUEgzxDXWOeWGMPe8WxefgkS0xdhsNJ3/zHfYBVdnLrjcKDjcEARAhEEse91l0SoabTRdz6fZ7RhJe//5VrU5M+ezJVI1vOcsPuV4eRcWyLzQF8R8vMRVqisFZ2bbLKrLq/VHz/gC3p5hdujM1J3PJc//YdS87gP7h5r2D6qIIEIgjh/IlReo7flieYRzHZV9WJz15GArK9UGUZWofr+TQWlVVLzsj2DkS2/6UvWLmZJE0jgia7WYPUSs1ojOulYo6OqF5sFnjhzNCgob5e36sWmNS/mx/zCs3VdX097OFkXmTSBCILwjXIDZ9mqG0xSYzSaLK/RX/kjY19neKRXKa+ivGLNHc/mLfi5TaJq7ALvbxr5pN6TxEtNpkAEQfSfCbMhobxGL73UhmkCffUy85TZ+oCXH+5heS4zvaFosrRKt3Rt1m2P5WQVqWMuP3Joz1j9c4PJfTcn+ltYVG57PGfOSkucB/vd3JF/eTtbg52tAZczwrFp37fZHeqCCmZKtW7aPEP8JQldRwIb7uyJv2gkkwWiKGLVE7nX3GyW+49BH+8eiHiG0/WNpDNS9gK13K3KCILoOBzYtLY3kAIhakoIdIGFd9mWPphFYh2fWBzaM/bmI04+NfIbSR4DXfRObg06O8NT5xpUakgUHY4V9rwysvOlIT5lsmMpJBBBEM6ucNt+36QrtNYc7Ef+bVx9ka3rnM3veVIqo5FaAhEE4XVxzbvGwgF+0hVaiRSRouB54qMdo1sf6nOeCafataXQGOjS2GThGlvNUrOSlzcUeKKtwfv+ppHzJ0KpeYWpK9AFbPmq62631Swz64zKKjTjWOGzvd7921wJnmWRaQL9t6NVk1WLjDOuM5bN1uvNmWwSGxI6WwLHPvI1v+sJpMOH5PQQ6Cs0WrKwQjuxkimqZPJKNEYbbcsVnZKRLkPjoI/v6wyfPxHs/iLUfTyYyDkVihPoUrQGikznV1LQy6f1d+K0j5aDPqUXDCUXTIEAEAhAIACBAAQCAAIBCAQgEIBAAEAgAIEABAIQCAAIBCAQgEAAAgEAgQAEAhAIQCAAgQCAQAACAQgEIBAAEAhAIACBAAQCAAIBCAQgEIBAAEAgAIEABAIQCEAgACAQgEAgDfkPJhwMhKEXvewAAAAASUVORK5CYII=',
        512 => 'iVBORw0KGgoAAAANSUhEUgAAAgAAAAIACAIAAAB7GkOtAAAACXBIWXMAAA7EAAAOxAGVKw4bAAAQxElEQVR42u3dv27bxgPAcbqNgVBDElgBWjhaOnDtJAF5hEJLniBLMgkooCcICrR9AQMFNNlTXsCL0FcwrKkrlw6GgQzR4MEc4uE3qEn9a/NHru7II/n5TO0iRwR537sjJe09fPwoA6B/vnIIAAQAAAEAQAAAEAAABAAAAQBAAAAQAAAEAAABAEAAABAAAAQAAAEAQAAAEAAABAAAAQBAAAAQAAAEAAABAEAAAAQAAAEAQAAAEAAABAAAAQBAAAAQAAAEAAABAEAAABAAAAQAAAEAQAAAEAAABAAAAQBAAAAQAAAEAAABAEAAAAQAAAEAQAAAEAAABAAAAQBAAAAQAAAEAAABAEAAABAAAAQAAAEAQAAAEAAABAAAAQBAAAAQAAAEAAABAEAAABAAAAEAQAAAEAAABAAAAQBAAAAQAAAEAAABAEAAABAAAAQAAAEAQAAAEAAABAAAAQBAAAAQAAAEAAABAEAAABAAAAEAQAAAEAAABAAAAQBAAAAQAAAEAAABAEAAABAAAAQAAAEAQAAAEAAABAAAAQBAAAAQAAAEAIAt3HMI+qaY5MV48OF/p7MDx6S3ylVVnlcf/ne5eOuY9Mrew8ePHIVum86G78f93NFgG8vFOsuycnV9Ow8IAK2Z4xvxCdsD6wMBIPWZvi0d4tlsGVkZCAAJjfsm+zSyLFACAaAZm30e831SWBPYHRIATPmxILAgEACiDf2m/CS+IFgu3sqAAGDoRwYQAAz9yAACgKEfGSARX98f3HcUUlNM8ue/fvv02QOHgrYbHu4/ffYgy/bKlQZYAfAl85ORJ3zopKOXF5YCAsAnJ/7z45HjQIeVq+roxYXjIACY+GMpgACY+Jv4YylA7dwEbth0Nnz+yzeOA30zPNwvJoP15bv15Y2jYQXQR7Z9wHaQFUDvbB70NPqDh0StAHo3+tv0h9vcErACMPpDT21uCZydXjkUAmD0Bw0gOltA9XHLF7bhtrAAGP3rs/nJb3q4Hk32nNQAATD6h7f5Ab8sy/x4E7dNZ8P3/5HKF9BqgAAY/YMN+kZ87tqDxmOgAQLQ+lV2U3d9/Vo3QU7gYjxoqgSeDRUAo/+dLRdr4z7BT+bpbFj/WlYDBMDov+2l4qeXiK3+H6rTAAEw+hv66W8GNCASHwSL4vmv3w4P9+u5MF6/erNcrH2lIrUvN9dZtldM6tgUGh7ul6vKSS4ALVDbYz/Lxfr1qzeuChrMQLmqhk/2a5juPH32QAOCswXUyqWxFTFJqW3P88fvS0dbAHp9GXg4mt6ufU19wrIFFNLPv38X++z/6Yc/rYJJ09npVbmqnj57EO9PDA/3/XiAACQ6/Ym6E7rZ8XecSdn68ib2XYFikrsZIABp2XxMJt7rH7288DW5tKUBZ6dXxWQQrwHDJ/suBwFISNTNH5v+tE7UBtgIEoCExNv8selPqxsQ75aAjaAgvnIIdj8RIz354IEH2q48r45exjqHo266CgBNnoVGfzTgC3OvcV7P55AFgE+O/jGm/0Z/NGAbfmF7R+4B7Hb+nYQ//4z+dM/m8dA49wPcDbYCaGj6H+NlfZU/XV0HxBip0/kNSysA0/9deeKTDov2bKhFgBVA+6f/Rn867+jFRfDB2iJAAOoPQOBzbvMTvg4snRdjk9MjoQLQ4um/G7/0R4yHgiwCBKDF0383fulbAyJsBFkECEALp//LxdrmD30TfMlrESAAdQj74cPN77k7qvSxAaE3gnwwWACij/5hP/pr9Ke3gm8E2QUSgMgBGA/CTv9t/tBnYSdAsX+Qsnt8EOxuwn7466cf/nRI6bP15U2W7QXduvGhMCuAOMIuMJeLtUMKYRcBbgULQCxhbzHZ/YcYkyG3ggUgTgDC7TCa/kOkyVDYG3UCwGZpOUz2jAeLgFuXql0gAejNghcsAhCA2CuAYNOKcnXteMK/rosq3NXqAwECEE7A20qe/YfYiwD3gQUgaADC3VYy+kPsS8MnwgQg0RWAvU749NWxTvCaFQArgDAnk88owmcvkOtw16yHQQWgu4tccIEgANEFfKLA/g986RpZB7psfRpAAAD4hHsOwReFupvk81/svhINMrHdnIpprkeXi7ehJu/FJLenJAA7n0YeKaPpoT/shsbm1aazg+Vi3eFtyWI8EIDPswVU69TGQeCuc9j5ySjedvZ0djA/GaX2xKS1sgAkdAU6CDQ2+h+PYi9Ai3E+Px518jx38QpAgFWkg0BTo39tf66TDbB5KwBWtbRSnaN/U3/x0xeLzVIBgN6O/iejXv1dBADIsiwrJnlTexfFOLdvLgD8LdQDGH4DgK1PuWFv//qt66Xq0tsRgL7zPDLbT8N7+9ddLwIAPR79E9iBsQskAEAjE/CBfwMCAIAAACAAAAgAAAIAgAAAIAAACAAAAgCAAAAIAAACAIAAACAAAAgAAAIAgAAAIAAACAAAAgCAAAAgAAAIAAACAIAAACAAAAgAAAIAgAAAIAAACAAAAgCAAAAgAAACAIAAACAAAAgAAAIAQNvdcwjosOlsuOMrlKvr8rxyJBEAaM24P50dBHqxgyzLylW1XLxVAgQA0lVM8vnxKPzLjvP58ahcVUcvLhxkOsM9ALpjfjKKMfrfzsBvfxTFJHeoEQBIa/QvxnUMzfPjkQYgANC70V8DEABISDHJ6xz9N3Z/vggEAALMxxuozjjXAAQAmtTgKBzuSVMQAGjbKGwRgAAAIADQpwm4XSAEAAABAEAAABAAAAQAAAEAQAAAEAAABAAAAQBAAAAQAAAEAAABAEAAABAAAAQAAAEAEAAABAAAAQBAAAAQAAAEAAABAEAAABAAAAQAAAEAQAAAEAAABAAAAQAghnsOAcUkL8aDYpIX43zHlypXVXlelavr8rxyYEEASHron86Gu4/7f7/geFORg3JVLRdvZQBSZguov6az4fx4FHD0/0cJ5sej6WzoOIMAkJb5yWg6O4jfmIP5ycjRBgEgodE/0sT/40sBDQABIAVhN/23bIC9IBAAGlZM8hp2fj5WnYNikjv+IAA0Of3v4Z8GBMD0P6958+f//vo4twgAAaCpIXjQ838AIAD9XQH0/B8ACEBvVwB5z/8BgAAAIAAAAgCAAAAgAAAIAAACAIAAACAAAAgAAAIAgAAAIAAACAAAAgCAAAAgAAAIAAACAIAAACAAAAgAAAIAgAAAIAAAAgCAAAAgAAAIAAACAIAAACAAAAhAx5SrKsjrTGdDBxO2vl4OAl2/1w6mAOxwAp1XDgK4fgUAAAHgjopJ7iCAi0UAenlOj53TsOXFMnAQBCAJy8VbBwHaefGuHQQBsLD9S6gnmtL5BzT+jEf33lEK/wZbQAJgYRvhwm76iYjg/wDvqJPnif1SAejgQjKBFcB19/4BzS5ruviOmh79w10m9m8FIKkVQNMBOK8avLzLVRVjatngRd69d5TCoOkOsACkJeAsr/FFQIOXd6Q/3WDVuveOIiWtkWuk8aWMAHQlAOEuiRRuAzTyaMRysY43shy9uPCOWv13YyyUfQZYAJIT6htOdpy31jw5KldV7JXH0csL76h1f/FjF4ivzBKA9AScNafwiNvRi4vaGlCuqhrmleV5Vdv41b13tBn9U5gyuwMsAB2XyD2uoxcXNewFLRfr2nYVNiNm7LB17x2VqyqR0T/zAGjtvr4/uO8obHORhFqcFpM8kQ8olquqXFXDJ/vDw/0YL/761Zuz06s639H68ubs9CrL9mIss7r3jjY9e/3qzfryJoUTcjobhnqby8XaTeBt7D18/MhR2Mb8ZBRqerJcrJNanxaTvBgPikm++xvcPEZSrq4bn1Fugr37TZfuvaPs/ZZmapskv/1RBFvgJrOmEYCOmM6G4X6kokrhcQtIahYyPx6FerUfvy8d0m24B7D9qB3u0wDj3LedwL/XN6EmWI6nAIQOQNAVpcfd4Pb0P+DtX5s/AhBFyIdBLQIgznzIA6ACEGcREPSbvywCIPz03/6PAMQKQNAvabEIANN/AWhZAwK+WsDHHqClo3/YD3+5ASAAEQWfX9gIot8BOAh6efoNyLvxSeD/IOTHMotJXq6qRD6KCXWan4zCfgo9he+zswLouOA/AmURQA+Fvfebuf1rBVCP9eVNMRkEnLkMD/ezbM/pS6/8/Pt3YV8wnS81sgLouAh3Ag48EUR/zE8CP/6Qwm+ZCUBfxPjRPk8E0RPBn/zJPP0pAG1fBMSYFkFqikke/HfxTP8FoAuLgGKcawDdHv1jrHRN//8zN4H/u/Xlu6fPHoR9TTeE6bDgN36zv36f2eP/VgCdWARkbgjTUZFWt6b/AtCYSCff/HikAXRs9I/xe792/3dkC2gn68ubSL/X+vTZA58Qxuj/eT/98KfDawXQwUWAdQBG/y9derb+rQASUK6q4HeDP6wD3BOmpYpJ/vzXbyON/uWqev3qjYMsAM0L/uUQ/7iKisng7PTKcaZdo//8eBTposh88UMgtoDCOHoR8WsIfT6ANo7+8V5/uVi79xvE3sPHjxyFVpz0WZYdvbxw3pO4eJv+G+Wqijrf6hVbQMFE3QjacEuAxOdA8Tb9P7D5IwCJOju9it2AzS2B9eU71wBJmc6Gz3/5JurJbxEsAOmvA95FeiLog+HhvqUAqU38Y5/2mW99iMA9gCjXQ23f7WxCRLNi7/jfHv1t/VsBtGIREOvjwf/29NkDO0I0YjobBv9R38/woV8BaI1yVcW+GfDBZkdIBqh56K/zY+pHLy+c2zHYAurC6vh2eMrzyvcjEkMxyYvxIPjPuWwz+tvnFAANuIPlYl2url02hJryF5O8kTPZ6C8A7fbbH0WDf10JaOO4/+HstZwVgNYvnFP4wffN7pAY8MVBP8uy+vd5PnrGeuxHADQgYg/ez7NMsnp6Whbjwftx/yC189PoLwAaAL1j9K+Nx0Brsr68KVfV8Ml+bc9NQxstF2tf9G8F0FlNPRcE6fPMjxVAx9XwhXFg9EcANACM/nySLaDGuC0MmVu+VgD9tLktXMOX6ILRHyuARLktTD/Z9rECIDs7vart66MhkYn/61dvjP4CwF/Xg08J0BObJ/19vbMA8Lf15Y2lAH2Y+J+dXjkUAoClACb+NMlN4ER5SJQuTWs86iMA3Nl0NkztaxrhTkP/cvHWzV4BQAYw9CMAyACGfgQAGcDQjwBwB8Ukn86GPj9MIvx4rwBgQYApPwJA7QuCYjxQAmob98vzypRfAEhxTVBMcrtDBLdcrMvVtfm+ANCaZUGWZVYG7DLTz7LMZF8A6EgPrA/4zBz//X8Y8QWAHpjOhg5Cj+f4tnQEAID++cohABAAAAQAAAEAQAAAEAAABAAAAQBAAAAQAAAEAAABAEAAABAAAAQAAAEAQAAAEAAABAAAAQBAAAAQAAAEAAABABAAAAQAAAEAQAAAEAAABAAAAQBAAAAQAAAEAAABAEAAABAAAAQAAAEAQAAAEAAABAAAAQBAAAAQAAAEAAABABAAAAQAAAEAQAAAEAAABAAAAQBAAAAQAAAEAAABAEAAABAAAAQAAAEAQAAAEAAABAAAAQBAAAAQAAAEAAABAEAAAAQAAAEAQAAAEAAABAAAAQBAAAAQAAAEAAABAEAAABAAAAQAAAEAQAAAEAAABAAAAQBAAAAQAAAEAAABAEAAAAQAAAEAQAAAEAAABAAAAQBAAAAQAAAEAAABAEAAABAAAAQAAAEAQAAAEAAABAAAAQBAAAC4m/8BTtO+lcAlp+IAAAAASUVORK5CYII=',
    ];
    $size = $_GET['app-icon'];
    if (!is_string($size) || !isset($icons[$size])) {
        http_response_code(404);
        exit;
    }
    header('Content-Type: image/png');
    header('Cache-Control: public, max-age=86400');
    echo base64_decode($icons[$size], true);
    exit;
}

session_name('mm_session');
ini_set('session.use_strict_mode', '1');
session_set_cookie_params([
    'httponly'=>true, 'samesite'=>'Strict',
    'secure'=>!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
]);
session_start();
$_SESSION['csrf'] ??= bin2hex(random_bytes(24));

final class InputError extends RuntimeException
{
    public function __construct(string $text)
    {
        parent::__construct(message($text));
    }
}
final class AccountUnavailable extends RuntimeException {}

function requireInput(bool $valid, string $message): void
{
    if (!$valid) {
        throw new InputError($message);
    }
}

function uid(): string
{
    return bin2hex(random_bytes(12));
}

function fresh(): array
{
    $categories = [];
    foreach (BUILTIN_CATEGORIES as $id => [$russian, $name, $type, $color, $icon]) {
        $categories[$id] = compact('id','name','type','color','icon');
    }
    return ['schema'=>1, 'password'=>'', 'version'=>0, 'wallets'=>[], 'transactions'=>[],
        'budgets'=>[], 'categories'=>$categories, 'schedules'=>[], 'invites'=>[],
        'settings'=>['base'=>'EUR','theme'=>'dark','accent'=>'brand','rates'=>['EUR'=>1], 'hidden'=>false, 'appName'=>'']
            + reportPreferences([], [])];
}

/** @param mixed $value */
function jsonText($value): string
{
    return json_encode($value, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
}

function storagePath(): string
{
    $configured = getenv('MONEY_MANAGER_DATA');
    $root = realpath(($_SERVER['DOCUMENT_ROOT'] ?? '') ?: __DIR__);
    if (!$root) {
        throw new RuntimeException('Web root cannot be resolved');
    }
    $dir = $configured !== false && $configured !== ''
        ? dirname($configured)
        : dirname($root) . '/.money-manager-' . substr(hash('sha256', __DIR__), 0, 12);
    $filename = $configured !== false && $configured !== '' ? basename($configured) : 'finances.json';
    if (substr($filename, -5) !== '.json') {
        throw new RuntimeException('Invalid storage file name');
    }
    return privateDirectory($dir) . '/' . $filename;
}

function privateDirectory(string $dir): string
{
    $root = realpath(($_SERVER['DOCUMENT_ROOT'] ?? '') ?: __DIR__);
    if (!$root) {
        throw new RuntimeException('Web root cannot be resolved');
    }
    $target = $dir;
    while (!is_dir($target) && dirname($target) !== $target) {
        $target = dirname($target);
    }
    $parent = realpath($target);
    // Check the existing ancestor before creating anything below it.
    if (!$parent || $parent === $root || strpos($parent, $root . '/') === 0) {
        throw new RuntimeException('Storage must be outside the document root');
    }
    if (!is_dir($dir) && !@mkdir($dir, 0700, true) && !is_dir($dir)) {
        throw new RuntimeException('Storage directory cannot be created');
    }
    $absolute = realpath($dir);
    if (!$absolute || $absolute === $root || strpos($absolute, $root . '/') === 0) {
        throw new RuntimeException('Storage must be outside the document root');
    }
    return $absolute;
}

/** @return mixed */
function withStore(callable $run, ?string $path = null)
{
    return withPrivateJson($path ?? storagePath(), 'fresh', function (array &$state) use ($run) {
        if (!isset($state['settings']['reportCardsVersion'])) {
            $state['settings'] = reportPreferences([], $state['settings']) + $state['settings'];
        }
        return $run($state);
    }, 'Хранилище заполнено. Освободите место, удалив ненужные фотографии.');
}

/** @return mixed */
function withPrivateJson(string $path, callable $create, callable $run, string $fullMessage)
{
    return withPrivateLock($path, function () use ($path, $create, $run, $fullMessage) {
        $exists = is_file($path);
        $state = $exists ? json_decode((string) file_get_contents($path, false, null, 0, MAX_STORE + 1), true, 512, JSON_THROW_ON_ERROR) : $create();
        if (!is_array($state) || ($state['schema'] ?? null) !== 1) {
            throw new RuntimeException('Invalid storage schema');
        }
        $before = $state;
        $result = $run($state);
        if ($before !== $state || !$exists) {
            $encoded = jsonText($state);
            requireInput(strlen($encoded) <= MAX_STORE, $fullMessage);
            $temporary = tempnam(dirname($path), '.saving-');
            if ($temporary === false) {
                throw new RuntimeException('Temporary file cannot be created');
            }
            try {
                if (file_put_contents($temporary, $encoded) !== strlen($encoded) || !rename($temporary, $path)) {
                    throw new RuntimeException('Atomic save failed');
                }
            } finally {
                if (is_file($temporary)) {
                    unlink($temporary);
                }
            }
        }
        return $result;
    });
}

/** @return mixed */
function withPrivateLock(string $path, callable $run)
{
    if (is_link($path) || is_link($path . '.lock')) {
        throw new RuntimeException('Unexpected storage symlink');
    }
    $oldMask = umask(0077);
    try {
        $lock = fopen($path . '.lock', 'c');
        if (!$lock) {
            throw new RuntimeException('Storage lock cannot be opened');
        }
        try {
            if (!flock($lock, LOCK_EX)) {
                throw new RuntimeException('Storage lock unavailable');
            }
            return $run();
        } finally {
            fclose($lock);
        }
    } finally {
        umask($oldMask);
    }
}

function rememberCookiePath(): ?string
{
    $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    return session_get_cookie_params()['secure'] && is_string($path)
        && preg_match('~^/(?!/)[A-Za-z0-9._/%-]*$~D', $path) ? $path : null;
}

function rememberCookieName(): string
{
    return 'mm_remember_' . substr(hash('sha256', __FILE__), 0, 12);
}

function rememberTokenKey(): string
{
    $token = $_COOKIE[rememberCookieName()] ?? '';
    return rememberCookiePath() !== null && is_string($token) && preg_match('/^[a-f0-9]{64}$/D', $token)
        ? hash('sha256', $token) : '';
}

function withRememberedDevices(callable $run)
{
    return withPrivateJson(storagePath() . '.sessions.json', fn() => ['schema'=>1,'devices'=>[]],
        function (array &$store) use ($run) {
            if (!is_array($store['devices'] ?? null)) {
                throw new RuntimeException('Invalid remembered device storage');
            }
            return $run($store['devices']);
        }, 'Хранилище аккаунтов заполнено.');
}

function rememberedDevice(): ?array
{
    static $devices = [];
    $key = rememberTokenKey();
    if ($key === '') {
        return null;
    }
    if (!array_key_exists($key, $devices)) {
        $devices[$key] = null;
        try {
            if (is_file(storagePath() . '.sessions.json')) {
                $devices[$key] = withRememberedDevices(fn(array $devices): ?array => $devices[$key] ?? null);
            }
        } catch (Throwable $error) {
            error_log('Money Manager: Could not read remembered sign-in: ' . $error->getMessage());
        }
    }
    $device = $devices[$key];
    return ($device['expires'] ?? 0) > time() ? $device : null;
}

function remembersAccount(string $subject, string $passwordHash): bool
{
    $device = rememberedDevice();
    return $passwordHash !== '' && ($device['subject'] ?? null) === $subject
        && hash_equals(hash('sha256', $passwordHash), $device['proof'] ?? '');
}

function writeRememberCookie(string $token, int $expires, string $path): void
{
    if (!setcookie(rememberCookieName(), $token, [
        'expires'=>$expires, 'path'=>$path, 'secure'=>true, 'httponly'=>true, 'samesite'=>'Strict',
    ])) {
        throw new RuntimeException('Could not send remembered sign-in cookie');
    }
}

function forgetRememberedDevice(): void
{
    $path = rememberCookiePath();
    if ($path === null || !isset($_COOKIE[rememberCookieName()])) {
        return;
    }
    $key = rememberTokenKey();
    if ($key !== '' && is_file(storagePath() . '.sessions.json')) {
        withRememberedDevices(function (array &$devices) use ($key): void { unset($devices[$key]); });
    }
    writeRememberCookie('', 1, $path);
    unset($_COOKIE[rememberCookieName()]);
}

function rememberDevice(string $subject, string $passwordHash): void
{
    $path = rememberCookiePath();
    requireInput($path !== null, 'Запоминание входа доступно по HTTPS.');
    if (remembersAccount($subject, $passwordHash)) {
        return;
    }
    $previous = rememberTokenKey();
    $token = bin2hex(random_bytes(32));
    $expires = time() + REMEMBER_LIFETIME;
    withRememberedDevices(function (array &$devices) use ($previous, $token, $subject, $passwordHash, $expires): void {
        $now = time();
        $devices = array_filter($devices, fn(array $device): bool => $device['expires'] > $now);
        unset($devices[$previous]);
        $devices[hash('sha256', $token)] = ['subject'=>$subject, 'proof'=>hash('sha256', $passwordHash), 'expires'=>$expires];
    });
    writeRememberCookie($token, $expires, $path);
    $_COOKIE[rememberCookieName()] = $token;
}

function field(array $input, string $key, int $max = 100, string $default = ''): string
{
    $value = $input[$key] ?? $default;
    requireInput(is_string($value) && strlen($value) <= $max && preg_match('//u', $value) === 1,
        'Проверьте длину и формат полей.');
    return trim($value);
}

function pick(string $value, array $list, string $message): string
{
    requireInput(in_array($value, $list, true), $message);
    return $value;
}

function asDate(string $value): string
{
    requireInput((bool) preg_match('/^(20\d\d|19\d\d)-(\d\d)-(\d\d)$/D', $value, $parts)
        && checkdate((int)$parts[2], (int)$parts[3], (int)$parts[1]), 'Укажите корректную дату.');
    return $value;
}

function amount(string $value, string $currency, bool $signed = false): int
{
    $value = str_replace([" ", "\u{00a0}", "\u{202f}", ','], ['', '', '', '.'], $value);
    $scale = CURRENCIES[$currency];
    requireInput((bool) preg_match('/^(-?)([0-9]{1,10})(?:\.([0-9]+))?$/D', $value, $parts)
        && strlen($parts[3] ?? '') <= $scale && ($signed || $parts[1] !== '-'),
        'Проверьте сумму и число знаков после запятой.');
    $units = (int)$parts[2] * 10 ** $scale + (int)str_pad($parts[3] ?? '', $scale, '0');
    requireInput($units <= 9_000_000_000_000 && ($signed || $units > 0),
        'Введите сумму в допустимом диапазоне.');
    return $parts[1] === '-' ? -$units : $units;
}

function role(array $state): array
{
    if ($state['password'] !== '' && is_string($_SESSION['owner'] ?? null)
        && hash_equals(hash('sha256', $state['password']), $_SESSION['owner'])) {
        return ['owner', '', true];
    }
    if (remembersAccount('owner', $state['password'])) {
        return ['owner', '', true];
    }
    $invite = $state['invites'][$_SESSION['invite'] ?? ''] ?? null;
    return $invite ? ['guest', $invite['wallet'], !($invite['readOnly'] ?? false)] : ['login', '', false];
}

function signInOwner(string $passwordHash): void
{
    session_regenerate_id(true);
    $_SESSION['owner'] = hash('sha256', $passwordHash);
    unset($_SESSION['invite']);
}

function scopedCategories(array $state, string $wallet): array
{
    $allowed = array_fill_keys(array_keys(BUILTIN_CATEGORIES), true);
    foreach ($state['transactions'] as $entry) {
        if ($entry['wallet'] === $wallet && $entry['type'] !== 'transfer') {
            $allowed[$entry['category']] = true;
        }
    }
    foreach ($state['budgets'] as $budget) {
        if (($budget['wallets'] ?? [$budget['wallet']]) === [$wallet]) {
            foreach ($budget['categories'] ?? [$budget['category']] as $category) {
                $allowed[$category] = true;
            }
        }
    }
    return array_intersect_key($state['categories'], $allowed);
}

function publicState(array $state, string $role, string $scope, bool $accountMode = false): array
{
    unset($state['password'], $state['loginAttempts'], $state['setupHash']);
    if ($role === 'guest') {
        unset($state['settings']['appName'], $state['profileName']);
        if ($accountMode) {
            $state['categories'] = scopedCategories($state, $scope);
        }
        $state['wallets'] = array_intersect_key($state['wallets'], [$scope=>true]);
        $state['transactions'] = array_filter($state['transactions'],
            fn($row) => $row['wallet'] === $scope && $row['type'] !== 'transfer');
        $state['budgets'] = array_filter($state['budgets'], fn($row) => ($row['wallets'] ?? [$row['wallet']]) === [$scope]);
        $state['schedules'] = $state['invites'] = [];
    } else {
        $state['invites'] = array_map(fn($i) => ['wallet'=>$i['wallet'],'name'=>$i['name'],'readOnly'=>$i['readOnly'] ?? false], $state['invites']);
    }
    foreach ($state['categories'] as &$category) {
        $category['displayName'] = categoryAliases($category)[language()];
    }
    unset($category);
    foreach ($state['transactions'] as &$row) {
        $row['hasReceipt'] = !empty($row['receipt']);
        unset($row['receipt']);
    }
    unset($row);
    return $state;
}

function receipt(string $input): string
{
    if ($input === '') {
        return '';
    }
    $bytes = substr($input, strlen('data:image/jpeg;base64,'));
    $image = base64_decode($bytes, true);
    requireInput(strpos($input, 'data:image/jpeg;base64,') === 0 && $image !== false
        && (@getimagesizefromstring($image)[2] ?? null) === IMAGETYPE_JPEG, 'Фото чека должно быть в формате JPEG.');
    return $input;
}

function wallet(array $state, string $id, bool $canUseArchived = false): array
{
    $row = $state['wallets'][$id] ?? null;
    requireInput((bool)$row && ($canUseArchived || !$row['archived']), 'Выберите доступный кошелёк.');
    return $row;
}

function transaction(array $in, array $state, array $previous, string $scope, bool $scheduled = false): array
{
    $type = pick(field($in, 'type'), TYPES, 'Укажите тип операции.');
    $from = field($in, 'wallet');
    requireInput($scope === '' || ($from === $scope && $type !== 'transfer'), 'Операция недоступна для гостя.');
    $currency = wallet($state, $from, ($previous['wallet'] ?? '') === $from)['currency'];
    $date = asDate(field($in, 'date'));
    $to = $category = '';
    $target = 0;
    $value = amount(field($in, 'amount'), $currency);
    if ($type === 'transfer') {
        $to = field($in, 'to');
        requireInput($to !== $from, 'Выберите другой кошелёк для перевода.');
        $toCurrency = wallet($state, $to, ($previous['to'] ?? '') === $to)['currency'];
        $target = $toCurrency === $currency ? $value : amount(field($in, 'target'), $toCurrency);
    } else {
        $category = field($in, 'category', 100, 'other');
        requireInput(in_array($state['categories'][$category]['type'] ?? null, [$type, 'both'], true), 'Выберите категорию операции.');
    }
    $name = field($in, 'name', 240);
    $note = field($in, 'note', 2000);
    $labels = array_values(array_unique(array_filter(array_map('trim', explode(',', field($in, 'labels', 300))), 'strlen')));
    $row = compact('type','to','category','target','date','name','note','labels') + ['wallet'=>$from,'amount'=>$value];
    if (!$scheduled) {
        $row['receipt'] = ($in['removeReceipt'] ?? false) ? '' : ($previous['receipt'] ?? '');
        if (!empty($in['receipt'])) {
            $row['receipt'] = receipt(field($in, 'receipt', 450_000));
        }
        foreach (['schedule', 'originalDate', 'importKey', 'pairedImportKey'] as $key) {
            if (isset($previous[$key])) {
                $row[$key] = $previous[$key];
            }
        }
    }
    return $row;
}

function nextDate(string $date, string $period, string $anchor): string
{
    $start = new DateTimeImmutable($date);
    if ($period === 'weekly') {
        return $start->modify('+7 days')->format('Y-m-d');
    }
    $next = $period === 'yearly' ? $start->modify('first day of this month')->modify('+1 year')
        : $start->modify('first day of next month');
    $day = min((int)substr($anchor, 8), (int)$next->format('t'));
    return $next->format('Y-m-') . sprintf('%02d', $day);
}

function syncSchedules(array &$state): void
{
    $today = date('Y-m-d');
    $changed = false;
    foreach ($state['schedules'] as $id => &$rule) {
        for ($count = 0; !$rule['paused'] && $rule['next'] && $rule['next'] <= $today && $count < 720; $count++) {
            $day = $rule['next'];
            $key = $id . '-' . $day;
            if (!isset($state['transactions'][$key])) {
                $state['transactions'][$key] = array_replace($rule['entry'],
                    ['date'=>$day,'schedule'=>$id,'originalDate'=>$day,'receipt'=>'']);
            }
            $rule['next'] = $rule['period'] === 'once' ? '' : nextDate($day, $rule['period'], $rule['entry']['date']);
            $changed = true;
        }
    }
    unset($rule);
    if ($changed) {
        $state['version']++;
    }
}

function rowId(array $input): string
{
    $id = field($input, 'id');
    requireInput($id === '' || (bool)preg_match('/^[a-z0-9-]{1,80}$/D', $id), 'Неверный идентификатор.');
    return $id;
}

function walletRecord(array $in): array
{
    $name = field($in, 'name', 160);
    requireInput($name !== '', 'Введите название кошелька.');
    $currency = pick(field($in, 'currency'), array_keys(CURRENCIES), 'Выберите валюту.');
    $kind = pick(field($in, 'kind'), ['card', 'cash', 'savings', 'credit', 'crypto'], 'Выберите тип кошелька.');
    $color = pick(field($in, 'color'), COLORS, 'Выберите цвет.');
    $opening = amount(field($in, 'opening', 50, '0'), $currency, true);
    $archived = !empty($in['archived']);
    return compact('name','currency','kind','color','opening','archived');
}

function categoryRecord(array $in): array
{
    $name = field($in, 'name', 160);
    requireInput($name !== '', 'Введите название категории.');
    $type = pick(field($in, 'type'), ['expense','income','both'], 'Выберите тип категории.');
    $color = pick(field($in, 'color'), COLORS, 'Выберите цвет.');
    $icon = pick(field($in, 'icon'), array_keys(CATEGORY_ICONS), 'Выберите значок.');
    return compact('name','type','color','icon');
}

function budgetRecord(array $in, array $state): array
{
    $name = field($in, 'name', 160);
    requireInput($name !== '', 'Введите название бюджета.');
    $wallet = field($in, 'wallet');
    $category = field($in, 'category');
    $wallets = $in['wallets'] ?? ($wallet === '' ? [] : [$wallet]);
    $categories = $in['categories'] ?? ($category === '' ? [] : [$category]);
    requireInput(is_array($wallets) && is_array($categories), 'Проверьте параметры бюджета.');
    foreach ($wallets as $id) {
        requireInput(is_string($id), 'Выберите кошельки бюджета.');
        wallet($state, $id, true);
    }
    foreach ($categories as $id) {
        requireInput(is_string($id) && in_array($state['categories'][$id]['type'] ?? null, ['expense','both'], true),
            'Выберите категории расходов.');
    }
    $wallets = array_values(array_unique($wallets));
    $categories = array_values(array_unique($categories));
    $currency = count($wallets) === 1 ? wallet($state, $wallets[0], true)['currency']
        : pick(field($in, 'currency', 8, $state['settings']['base']), array_keys(CURRENCIES), 'Укажите валюту бюджета.');
    $limit = amount(field($in, 'limit'), $currency);
    $period = pick(field($in, 'period'), ['weekly','monthly','yearly','custom'], 'Укажите период бюджета.');
    $start = field($in, 'start');
    if ($start !== '') {
        $start = asDate($start);
    }
    $from = $period === 'custom' ? asDate(field($in, 'from')) : '';
    $until = $period === 'custom' ? asDate(field($in, 'until')) : '';
    requireInput($from <= $until, 'Дата окончания должна быть позже начала.');
    return compact('name','wallets','categories','limit','currency','period','start','from','until');
}

function settingsRecord(array $input, array $current): array
{
    $appName = field($input, 'appName', 240, $current['appName'] ?? '');
    requireInput(preg_match('/^[^\p{Cc}]{0,60}$/uD', $appName) === 1,
        'Название приложения должно содержать не более 60 символов в одной строке.');
    $base = pick(field($input, 'base'), array_keys(CURRENCIES), 'Выберите основную валюту.');
    $theme = pick(field($input, 'theme'), ['dark','light','auto'], 'Выберите тему.');
    $accent = pick(field($input, 'accent'), COLORS, 'Выберите цвет акцента.');
    $rates = ['EUR'=>1];
    requireInput(is_array($input['rates'] ?? null), 'Проверьте список курсов.');
    foreach (CURRENCIES as $currency => $scale) {
        $rate = $input['rates'][$currency] ?? '';
        if ($currency === 'EUR' || $rate === '') {
            continue;
        }
        requireInput(is_numeric($rate) && $rate >= 0.000001 && $rate <= 1_000_000, 'Проверьте валютный курс.');
        $rates[$currency] = (float)$rate;
    }
    return compact('base','theme','accent','rates','appName') + ['hidden'=>!empty($input['hidden'])]
        + reportPreferences($input, $current) + $current;
}

function reportPreferences(array $input, array $current): array
{
    $reportCards = $input['reportCards'] ?? $current['reportCards'] ?? REPORT_CARDS;
    requireInput(is_array($reportCards) && count($reportCards) <= count(REPORT_CARDS), 'Проверьте список карточек статистики.');
    foreach ($reportCards as $card) {
        requireInput(is_string($card) && in_array($card, REPORT_CARDS, true), 'Проверьте список карточек статистики.');
    }
    $previousVersion = isset($input['reportCards'])
        ? ($input['reportCardsVersion'] ?? 1)
        : ($current['reportCardsVersion'] ?? 1);
    if ($previousVersion === 1) {
        $reportCards[] = 'labels';
    }
    $reportCards = array_values(array_intersect(REPORT_CARDS, $reportCards));
    $reportCardsVersion = REPORT_CARDS_VERSION;
    $reportPeriod = pick(field($input, 'reportPeriod', 20, $current['reportPeriod'] ?? 'month'),
        array_keys(REPORT_PERIODS), 'Выберите начальный период статистики.');
    return compact('reportCards','reportPeriod','reportCardsVersion');
}

function formatAmount(int $units, string $currency): string
{
    $scale = CURRENCIES[$currency];
    return number_format($units / 10 ** $scale, $scale, '.', '');
}

function inputTransaction(array $row, array $state): array
{
    requireInput(is_int($row['amount'] ?? null) && is_array($row['labels'] ?? null), 'В копии повреждена операция.');
    foreach ($row['labels'] as $label) {
        requireInput(is_string($label), 'В копии повреждены метки операции.');
    }
    $row['amount'] = formatAmount($row['amount'], wallet($state, field($row, 'wallet'), true)['currency']);
    $row['labels'] = implode(',', $row['labels']);
    if (($row['type'] ?? '') === 'transfer') {
        requireInput(is_int($row['target'] ?? null), 'В копии повреждён перевод.');
        $row['target'] = formatAmount($row['target'], wallet($state, field($row, 'to'), true)['currency']);
    }
    return $row;
}

function restore(array $incoming, array &$state): void
{
    requireInput(($incoming['schema'] ?? null) === 1, 'Выберите JSON-копию Money Manager.');
    $next = fresh();
    foreach (['wallets','categories','transactions','budgets','schedules','settings'] as $key) {
        requireInput(is_array($incoming[$key] ?? null), 'В копии отсутствует обязательный раздел.');
        if ($key === 'settings') {
            continue;
        }
        foreach ($incoming[$key] as $id => $row) {
            requireInput(is_string($id) && rowId(['id'=>$id]) === $id && is_array($row), 'В копии есть повреждённая запись.');
        }
    }
    $next['settings'] = settingsRecord($incoming['settings'], $next['settings']);
    $next['categories'] = [];
    foreach ($incoming['categories'] as $id => $row) {
        $next['categories'][$id] = categoryRecord($row) + ['id'=>$id];
    }
    requireInput(($next['categories']['other']['type'] ?? '') === 'both', 'В копии отсутствует категория «Прочее».');
    foreach ($incoming['wallets'] as $id => $row) {
        $currency = pick(field($row, 'currency'), array_keys(CURRENCIES), 'Неверная валюта в копии.');
        $next['wallets'][$id] = walletRecord(array_replace($row, ['opening'=>formatAmount($row['opening'] ?? 0, $currency)]));
    }
    foreach ($incoming['transactions'] as $id => $row) {
        $validated = transaction(inputTransaction($row, $next), $next, ['wallet'=>$row['wallet'],'to'=>$row['to'] ?? ''], '');
        foreach (['schedule','originalDate','importKey','pairedImportKey'] as $key) {
            if (isset($row[$key])) {
                $validated[$key] = field($row, $key);
            }
        }
        $next['transactions'][$id] = $validated;
    }
    foreach ($incoming['budgets'] as $id => $row) {
        $currency = pick(field($row, 'currency'), array_keys(CURRENCIES), 'Неверная валюта в копии.');
        requireInput(is_int($row['limit'] ?? null), 'В копии повреждён бюджет.');
        $next['budgets'][$id] = budgetRecord(array_replace($row, ['limit'=>formatAmount($row['limit'], $currency)]), $next);
    }
    foreach ($incoming['schedules'] as $id => $row) {
        $entry = $row['entry'] ?? null;
        requireInput(is_array($entry), 'В копии повреждён план.');
        $next['schedules'][$id] = [
            'entry'=>transaction(inputTransaction($entry, $next), $next, $entry, '', true),
            'period'=>pick(field($row, 'period'), PERIODS, 'Неверный период в копии.'),
            'next'=>empty($row['next']) ? '' : asDate(field($row, 'next')),
            'paused'=>!empty($row['paused']),
        ];
    }
    $next['password'] = $state['password'];
    if (isset($state['profileName'])) $next['profileName'] = $state['profileName'];
    $next['version'] = $state['version'];
    $state = $next;
}

function merchantKey(string $name): string
{
    $name = function_exists('mb_strtolower') ? mb_strtolower($name, 'UTF-8') : strtolower($name);
    return (string)preg_replace('/[^\p{L}]+/u', ' ', trim($name));
}

function csvCategoryPatterns(array $categories): array
{
    $patterns = [];
    foreach ($categories as $id => $category) {
        if ($id === 'other') continue;
        foreach (array_unique(categoryAliases($category)) as $name) {
            foreach (explode('/', $name) as $alias) {
                $words = preg_split('/[^\p{L}\p{N}]+/u', $alias, -1, PREG_SPLIT_NO_EMPTY);
                if (!$words) continue;
                $pattern = implode('[^\p{L}\p{N}]+', array_map(static fn($word) => preg_quote($word, '~'), $words));
                $patterns[$id][$pattern] = '~(?<![\p{L}\p{N}])'.$pattern.'(?![\p{L}\p{N}])~iu';
            }
        }
    }
    return $patterns;
}

function csvCategory(array $in, array $categories, array $patterns, array $learned, string $type, string $name, string $note): array
{
    $explicit = field($in, 'categoryId');
    if ($explicit !== '') {
        requireInput(in_array($categories[$explicit]['type'] ?? null, [$type, 'both'], true), 'Выберите категорию операции.');
        return [$explicit, 'manual'];
    }
    $categoryName = field($in, 'category', 160);
    if ($categoryName !== '') {
        foreach ($categories as $id => $category) {
            if (in_array($category['type'], [$type, 'both'], true) && in_array($categoryName, categoryAliases($category), true)) {
                return [$id, 'column'];
            }
        }
    }
    foreach (['name'=>$name, 'note'=>$note] as $source => $text) {
        if ($text === '') continue;
        $matches = [];
        foreach ($patterns as $id => $aliases) {
            if (!in_array($categories[$id]['type'], [$type, 'both'], true)) continue;
            foreach ($aliases as $pattern) {
                if (preg_match($pattern, $text, $match)) {
                    $matches[$id] = $match[0];
                    break;
                }
            }
        }
        if (count($matches) === 1) return [array_key_first($matches), $source, reset($matches)];
        if ($matches) return ['other', 'ambiguous'];
    }
    $history = $learned[$type.':'.merchantKey($name)] ?? [];
    if (count($history) === 1) return [array_key_first($history), 'history'];
    return ['other', $history ? 'ambiguous' : 'unmatched'];
}

function CSVImport(array $input, array &$state, bool $preview = false): int|array
{
    $wallet = field($input, 'wallet');
    $currency = wallet($state, $wallet)['currency'];
    $rows = $input['rows'] ?? null;
    requireInput(is_array($rows) && count($rows) > 0 && count($rows) <= 5000, 'В одном файле должно быть до 5 000 операций.');
    $known = $learned = $occurrences = $existing = $result = [];
    $patterns = csvCategoryPatterns($state['categories']);
    foreach ($state['transactions'] as $row) {
        foreach (array_filter([$row['importKey'] ?? '', $row['pairedImportKey'] ?? '']) as $key) {
            $known[$key] = true;
        }
        if ($row['type'] !== 'transfer' && $row['name'] !== '' && $row['category'] !== 'other') {
            $learned[$row['type'] . ':' . merchantKey($row['name'])][$row['category']] = true;
        }
        if ($preview && $row['type'] !== 'transfer' && $row['wallet'] === $wallet) {
            $key = jsonText([$row['date'], $row['type'], $row['amount'], merchantKey($row['name'])]);
            $existing[$key] = ($existing[$key] ?? 0) + 1;
        }
    }
    $count = 0;
    foreach ($rows as $i => $in) {
        try {
            requireInput(is_array($in), 'Некорректная запись.');
            $date = asDate(field($in, 'date'));
            $value = amount(field($in, 'amount'), $currency, true);
            requireInput($value !== 0, 'Сумма должна отличаться от нуля.');
            requireInput(field($in, 'currency') === '' || strtoupper(field($in, 'currency')) === $currency, 'Валюта строки должна совпадать с валютой кошелька.');
            $type = pick(field($in, 'type', 30, $value < 0 ? 'expense' : 'income'), ['expense','income'], 'Укажите вид дохода или расхода.');
            $name = field($in, 'name', 240);
            $note = field($in, 'note', 2000);
            $base = hash('sha256', jsonText([$wallet,$date,$type,abs($value),$name,$note]));
            $occurrences[$base] = ($occurrences[$base] ?? 0) + 1;
            $importKey = hash('sha256', $base . ':' . $occurrences[$base]);
            $duplicate = isset($known[$importKey]);
            if (!$preview && ($duplicate || ($in['skip'] ?? false) === true)) {
                continue;
            }
            [$category, $reason, $matchedText] = csvCategory($in, $state['categories'], $patterns, $learned, $type, $name, $note) + [2=>''];
            $row = transaction(array_replace($in, compact('wallet','type','category'),
                ['amount'=>formatAmount(abs($value), $currency)]), $state, [], '');
            if ($preview) {
                $matchKey = jsonText([$date, $type, abs($value), merchantKey($name)]);
                if ($duplicate && ($existing[$matchKey] ?? 0) > 0) $existing[$matchKey]--;
                $result[] = compact('date','type','name','note','category','reason','matchedText','duplicate','matchKey') + ['amount'=>abs($value)];
            } else {
                $state['transactions'][uid()] = $row + compact('importKey');
                $count++;
            }
        } catch (InputError $error) {
            $line = is_array($in) && is_int($in['sourceLine'] ?? null) && $in['sourceLine'] >= 2 ? $in['sourceLine'] : $i + 2;
            throw new InputError(message('Строка ') . $line . '. ' . $error->getMessage());
        }
    }
    if (!$preview) return $count;
    foreach ($result as &$row) {
        $key = $row['matchKey'];
        $row['possibleDuplicate'] = !$row['duplicate'] && ($existing[$key] ?? 0) > 0;
        if ($row['possibleDuplicate']) $existing[$key]--;
        unset($row['matchKey']);
    }
    unset($row);
    return $result;
}

function replaceLabel(array &$labels, string $old, string $new): bool
{
    $match = array_search($old, $labels, true);
    if ($match === false) {
        return false;
    }
    if ($new === '') {
        unset($labels[$match]);
    } else {
        $labels[$match] = $new;
    }
    $labels = array_values(array_unique($labels));
    requireInput(strlen(implode(',', $labels)) <= 300, 'Список меток слишком длинный.');
    return true;
}

function inviteReadOnly(array $input): bool
{
    $readOnly = $input['readOnly'] ?? true;
    requireInput(is_bool($readOnly), 'Выберите права доступа по ссылке.');
    return $readOnly;
}

function applyChange(string $action, array $in, array &$state, string $scope): array
{
    $id = rowId($in);
    if ($scope !== '') {
        requireInput(in_array($action, ['transaction','deleteTransaction'], true), 'Раздел доступен владельцу.');
        if ($id !== '') {
            $old = $state['transactions'][$id] ?? [];
            requireInput(($old['wallet'] ?? '') === $scope && ($old['type'] ?? '') !== 'transfer', 'У вас нет доступа к операции.');
        }
    }
    switch ($action) {
        case 'transaction':
            requireInput($id === '' || isset($state['transactions'][$id]), 'Операция уже удалена.');
            $state['transactions'][$id ?: uid()] = transaction($in, $state, $state['transactions'][$id] ?? [], $scope);
            break;
        case 'deleteTransaction':
            unset($state['transactions'][$id]);
            break;
        case 'renameLabel':
        case 'deleteLabel':
            $old = field($in, 'label', 300);
            $new = $action === 'renameLabel' ? field($in, 'name', 300) : '';
            requireInput($old !== '' && ($action === 'deleteLabel' || ($new !== '' && strpos($new, ',') === false
                && preg_match('/\p{Cc}/u', $new) === 0)), 'Введите одну метку.');
            $found = false;
            foreach ($state['transactions'] as &$row) {
                $found = replaceLabel($row['labels'], $old, $new) || $found;
            }
            unset($row);
            foreach ($state['schedules'] as &$rule) {
                $found = replaceLabel($rule['entry']['labels'], $old, $new) || $found;
            }
            unset($rule);
            requireInput($found, 'Метка больше не используется.');
            break;
        case 'combineTransfers':
            $ids = $in['ids'] ?? [];
            requireInput(is_array($ids) && count($ids) === 2, 'Выберите расход и доход для перевода.');
            $pair = [];
            foreach ($ids as $key) {
                requireInput(is_string($key) && isset($state['transactions'][$key]), 'Обновите список операций.');
                $row = $state['transactions'][$key];
                $pair[$row['type']] = [$key, $row];
            }
            requireInput(isset($pair['expense'], $pair['income']), 'Выберите один расход и один доход.');
            [$outId, $out] = $pair['expense'];
            [$inId, $credit] = $pair['income'];
            requireInput($out['wallet'] !== $credit['wallet'] && $out['date'] === $credit['date'],
                'Для объединения нужны два разных кошелька и одна дата.');
            requireInput(!isset($out['schedule']) && !isset($credit['schedule']),
                'Для запланированных операций измените исходный план.');
            $outCurrency = wallet($state, $out['wallet'], true)['currency'];
            $inCurrency = wallet($state, $credit['wallet'], true)['currency'];
            requireInput($outCurrency !== $inCurrency || $out['amount'] === $credit['amount'],
                'У переводов в одной валюте суммы должны совпадать.');
            requireInput(empty($out['receipt']) || empty($credit['receipt']), 'Сначала отсоедините одно из двух фото.');
            $labels = array_values(array_unique([...$out['labels'], ...$credit['labels']]));
            $note = implode("\n", array_unique(array_filter([$out['note'], $credit['note']])));
            requireInput(strlen(implode(',', $labels)) <= 300 && strlen($note) <= 2000, 'Сократите заметки или список меток.');
            $state['transactions'][$outId] = array_replace($out, [
                'type'=>'transfer','category'=>'','to'=>$credit['wallet'],'target'=>$credit['amount'],
                'labels'=>$labels,'note'=>$note,'receipt'=>$out['receipt'] ?: $credit['receipt'],
                'pairedImportKey'=>$credit['importKey'] ?? '',
            ]);
            unset($state['transactions'][$inId]);
            break;
        case 'bulk':
            $ids = $in['ids'] ?? [];
            requireInput(is_array($ids) && count($ids) > 0 && count($ids) <= 5000, 'Выберите операции.');
            $mode = pick(field($in, 'mode'), ['delete','category','label'], 'Выберите действие.');
            foreach ($ids as $key) {
                requireInput(is_string($key) && isset($state['transactions'][$key]), 'Обновите список операций.');
                if ($mode === 'delete') {
                    unset($state['transactions'][$key]);
                } elseif ($mode === 'category') {
                    $category = field($in, 'category');
                    $type = $state['transactions'][$key]['type'];
                    requireInput($type !== 'transfer' && in_array($state['categories'][$category]['type'] ?? null, [$type,'both'], true), 'Категория должна подходить всем выбранным операциям.');
                    $state['transactions'][$key]['category'] = $category;
                } else {
                    $label = field($in, 'label', 100);
                    requireInput($label !== '' && strpos($label, ',') === false, 'Введите одну метку.');
                    $labels = array_values(array_unique([...$state['transactions'][$key]['labels'], $label]));
                    requireInput(strlen(implode(',', $labels)) <= 300, 'Список меток слишком длинный.');
                    $state['transactions'][$key]['labels'] = $labels;
                }
            }
            break;
        case 'wallet':
            $row = walletRecord($in);
            $old = $state['wallets'][$id] ?? null;
            requireInput($id === '' || $old !== null, 'Кошелёк уже удалён.');
            if ($old && $old['currency'] !== $row['currency']) {
                foreach (array_merge(array_values($state['transactions']),array_column($state['schedules'], 'entry')) as $tx) {
                    requireInput($tx['wallet'] !== $id && $tx['to'] !== $id, 'В кошельке есть операции или планы. Создайте новый кошелёк для другой валюты.');
                }
                foreach ($state['budgets'] as $budget) {
                    requireInput(!in_array($id, $budget['wallets'] ?? [$budget['wallet']], true), 'В кошельке есть бюджет. Удалите или перенесите его.');
                }
            }
            if ($row['archived']) {
                foreach ($state['schedules'] as $rule) {
                    if ($rule['next'] !== '' && !$rule['paused']) {
                        requireInput($rule['entry']['wallet'] !== $id && $rule['entry']['to'] !== $id, 'Сначала остановите запланированные операции этого кошелька.');
                    }
                }
            }
            $state['wallets'][$id ?: uid()] = $row;
            break;
        case 'categoryOrder':
            $order = $in['order'] ?? null;
            requireInput(is_array($order) && count($order) === count($state['categories']),
                'Список категорий изменился. Обновите страницу и повторите.');
            $sorted = [];
            foreach ($order as $categoryId) {
                requireInput(is_string($categoryId) && isset($state['categories'][$categoryId]) && !isset($sorted[$categoryId]),
                    'Список категорий изменился. Обновите страницу и повторите.');
                $sorted[$categoryId] = $state['categories'][$categoryId];
            }
            $state['categories'] = $sorted;
            break;
        case 'category':
            $row = categoryRecord($in);
            $old = $state['categories'][$id] ?? null;
            requireInput($id === '' || $old !== null, 'Категория уже удалена.');
            requireInput($id !== 'other' || $row['type'] === 'both', 'Категория «Прочее» подходит всем операциям.');
            if ($old && $row['type'] !== 'both' && $old['type'] !== $row['type']) {
                foreach (array_merge(array_values($state['transactions']), array_column($state['schedules'], 'entry')) as $tx) {
                    requireInput($tx['category'] !== $id || $tx['type'] === $row['type'], 'Категория используется в других типах операций.');
                }
                foreach ($state['budgets'] as $budget) {
                    requireInput(!in_array($id, $budget['categories'] ?? [$budget['category']], true) || $row['type'] === 'expense', 'Категория используется в бюджете.');
                }
            }
            $id = $id ?: uid();
            $state['categories'][$id] = $row + compact('id');
            break;
        case 'budget':
            $in['currency'] = $state['budgets'][$id]['currency'] ?? $state['settings']['base'];
            $state['budgets'][$id ?: uid()] = budgetRecord($in, $state);
            break;
        case 'deleteBudget':
            unset($state['budgets'][$id]);
            break;
        case 'schedule':
            $old = $state['schedules'][$id] ?? null;
            $entry = transaction($in, $state, $old['entry'] ?? [], '', true);
            $period = pick(field($in, 'period'), PERIODS, 'Выберите повторение.');
            $next = $old && $old['period'] === $period && $old['entry']['date'] === $entry['date']
                ? $old['next'] : $entry['date'];
            $paused = !empty($in['paused']);
            if (!$paused && $next !== '') {
                wallet($state, $entry['wallet']);
                if ($entry['to'] !== '') {
                    wallet($state, $entry['to']);
                }
            }
            $state['schedules'][$id ?: uid()] = compact('entry','period','next','paused');
            break;
        case 'deleteSchedule':
            unset($state['schedules'][$id]);
            break;
        case 'reportPreferences':
            $state['settings'] = reportPreferences(['reportCardsVersion'=>REPORT_CARDS_VERSION] + $in, $state['settings']) + $state['settings'];
            break;
        case 'settings':
            $state['settings'] = settingsRecord($in, $state['settings']);
            break;
        case 'invite':
            $wallet = field($in, 'wallet');
            wallet($state, $wallet);
            $name = field($in, 'name', 160);
            requireInput($name !== '', 'Введите имя участника или название доступа.');
            $readOnly = inviteReadOnly($in);
            $token = bin2hex(random_bytes(24));
            $state['invites'][hash('sha256', $token)] = compact('wallet','name','readOnly');
            return compact('token','readOnly');
        case 'inviteAccess':
            requireInput(isset($state['invites'][$id]), 'Ссылка доступа недействительна или отозвана.');
            $state['invites'][$id]['readOnly'] = inviteReadOnly($in);
            break;
        case 'revoke':
            unset($state['invites'][$id]);
            break;
        case 'import':
            return ['imported'=>CSVImport($in, $state)];
        case 'restore':
            try {
                restore($in['backup'] ?? [], $state);
            } catch (TypeError $error) {
                throw new InputError('Копия содержит повреждённые записи.');
            }
            break;
        default:
            throw new InputError('Неизвестное действие.');
    }
    return [];
}

function respond(array $body, int $status = 200): void
{
    http_response_code($status);
    header('Content-Type: application/json; charset=UTF-8');
    if (isset($body['error'])) {
        $body['error'] = message($body['error']);
    }
    echo jsonText($body);
    exit;
}

function walletBuild(): string
{
    return hash_file('sha256', __FILE__) ?: '';
}

function accountDirectory(): string
{
    return storagePath() . '.accounts';
}

function accountStore(string $id, string $admin): string
{
    if (!preg_match('/^[a-f0-9]{24}$/D', $id)) {
        throw new RuntimeException('Invalid account identifier');
    }
    return $id === $admin ? storagePath() : accountDirectory() . '/account-' . $id . '.json';
}

function freshAccountRegistry(): array
{
    return ['schema'=>1, 'admin'=>'', 'open'=>false, 'accounts'=>[], 'shares'=>[], 'rate'=>[]];
}

function accountConfiguration(): array
{
    if (!is_file(accountDirectory() . '/accounts.json')) {
        return ['admin'=>'', 'open'=>false];
    }
    return withAccountRegistry(fn(array $registry): array => ['admin'=>$registry['admin'], 'open'=>$registry['open']]);
}

function accountEnabled(array $registry, string $id): bool
{
    return isset($registry['accounts'][$id]) && empty($registry['accounts'][$id]['deleting'])
        && ($registry['open'] || $id === $registry['admin']);
}

function accountProfile(array $input): array
{
    $username = strtolower(field($input, 'username', 40));
    requireInput(preg_match('/^[a-z0-9][a-z0-9._-]{2,39}$/D', $username) === 1,
        'Используйте от 3 до 40 латинских букв, цифр, точек, дефисов или подчёркиваний для логина.');
    return ['username'=>$username, 'name'=>accountDisplayName($input)];
}

function accountDisplayName(array $input): string
{
    $name = field($input, 'displayName', 256);
    requireInput(preg_match('/^[^\p{Cc}]{1,64}$/uD', $name) === 1, 'Введите имя длиной до 64 символов.');
    return $name;
}

function openAccountSetting(array $input): bool
{
    $open = $input['open'] ?? null;
    requireInput(is_bool($open), 'Укажите, открыт ли доступ к аккаунтам.');
    return $open;
}

function initializeAdministrator(string $passwordHash, array $input): void
{
    $account = ['id'=>uid(), 'password'=>$passwordHash] + accountProfile($input);
    $open = openAccountSetting($input);
    forgetRememberedDevice();
    withAccountRegistry(function (array &$registry) use ($account, $open): void {
        requireInput($registry['admin'] === '', 'Режим аккаунтов изменился. Обновите страницу.');
        $registry['admin'] = $account['id'];
        $registry['accounts'][$account['id']] = $account;
        $registry['open'] = $open;
    });
    unset($_SESSION['owner'], $_SESSION['invite']);
    signInAccount($account);
}

function administratorOverview(string $admin): array
{
    return withAccountRegistry(function (array $registry) use ($admin): array {
        requireInput($registry['admin'] === $admin, 'Раздел доступен только администратору.');
        $accounts = [];
        $count = 0;
        foreach ($registry['accounts'] as $id => $account) {
            $deleting = !empty($account['deleting']);
            $count += $deleting ? 0 : 1;
            $accounts[] = ['id'=>$id, 'name'=>$account['name'], 'username'=>$account['username'],
                'admin'=>$id === $admin, 'deleting'=>$deleting];
        }
        return ['open'=>$registry['open'], 'count'=>$count, 'accounts'=>$accounts];
    });
}

function updateAccountSetting(string $admin, bool $open): void
{
    withAccountRegistry(function (array &$registry) use ($admin, $open): void {
        requireInput($registry['admin'] === $admin, 'Раздел доступен только администратору.');
        $registry['open'] = $open;
    });
}

function deleteAccount(string $admin, string $id): void
{
    withAccountRegistry(function (array &$registry) use ($admin, $id): void {
        requireInput($registry['admin'] === $admin && $id !== $admin && isset($registry['accounts'][$id]),
            'Выберите аккаунт для удаления.');
        $registry['accounts'][$id]['deleting'] = true;
        $registry['shares'] = array_filter($registry['shares'], fn(array $share): bool =>
            $share['member_id'] !== $id && $share['owner_id'] !== $id);
    });
    $path = accountStore($id, $admin);
    withPrivateLock($path, function () use ($path): void {
        if (is_file($path) && !unlink($path)) {
            throw new RuntimeException('Could not delete the account financial data');
        }
    });
    withAccountRegistry(function (array &$registry) use ($id): void {
        unset($registry['accounts'][$id]);
    });
}

/** @return mixed */
function withAccountRegistry(callable $run)
{
    return withPrivateJson(privateDirectory(accountDirectory()) . '/accounts.json', 'freshAccountRegistry', function (array &$registry) use ($run) {
        if (!is_string($registry['admin'] ?? null) || !is_bool($registry['open'] ?? null)) {
            throw new RuntimeException('Invalid account settings');
        }
        foreach (['accounts','shares','rate'] as $name) {
            if (!isset($registry[$name]) || !is_array($registry[$name])) {
                throw new RuntimeException('Invalid account registry');
            }
        }
        return $run($registry);
    }, 'Хранилище аккаунтов заполнено.');
}

function accountByUsername(array $registry, string $username): ?array
{
    foreach ($registry['accounts'] as $account) {
        if ($account['username'] === $username) {
            return $account;
        }
    }
    return null;
}

function accountRate(string $action, int $limit): void
{
    $key = hash('sha256', $action . '|' . ($_SERVER['REMOTE_ADDR'] ?? ''));
    $now = time();
    $allowed = withAccountRegistry(function (array &$registry) use ($key, $now, $limit): bool {
        $registry['rate'] = array_filter($registry['rate'], fn(array $row): bool => $row['expires'] > $now);
        $bucket = $registry['rate'][$key] ?? ['expires'=>$now+600,'attempts'=>0];
        if ($bucket['attempts'] >= $limit) {
            return false;
        }
        $bucket['attempts']++;
        $registry['rate'][$key] = $bucket;
        return true;
    });
    if (!$allowed) {
        respond(['error'=>'Слишком много попыток. Повторите вход через несколько минут.'], 429);
    }
}

function signedInAccount(): ?array
{
    [$id, $proof] = $_SESSION['account'] ?? ['', ''];
    if ($id !== '' && $proof !== '') {
        $account = withAccountRegistry(fn(array $registry) => accountEnabled($registry, $id) ? $registry['accounts'][$id] : null);
        if ($account && hash_equals(hash('sha256', $account['password']), $proof)) {
            return $account;
        }
    }
    $subject = rememberedDevice()['subject'] ?? '';
    if ($subject === '' || $subject === 'owner') {
        return null;
    }
    $account = withAccountRegistry(fn(array $registry) => accountEnabled($registry, $subject) ? $registry['accounts'][$subject] : null);
    return $account && remembersAccount($subject, $account['password']) ? $account : null;
}

function signInAccount(array $account): void
{
    session_regenerate_id(true);
    $_SESSION['account'] = [$account['id'], hash('sha256', $account['password'])];
}

function newAccountPassword($password): string
{
    requireInput(is_string($password) && strlen($password) <= 72 && strpos($password, "\0") === false
        && preg_match('/^.{10,}$/usD', $password) === 1, 'Пароль должен содержать минимум 10 символов.');
    return $password;
}

function verifyCurrentAccountPassword(array $account, array $input): void
{
    accountRate('change-password', 15);
    $current = $input['current'] ?? '';
    requireInput(is_string($current) && strlen($current) <= 72 && strpos($current, "\0") === false
        && password_verify($current, $account['password']), 'Текущий пароль неверен.');
}

function accountAuthentication(string $action, array $input): array
{
    accountRate($action, $action === 'register' ? 8 : 20);
    $username = strtolower(field($input, 'username', 40));
    $password = $input['password'] ?? '';
    requireInput(is_string($password) && strlen($password) <= 72 && strpos($password, "\0") === false,
        'Проверьте длину и формат полей.');
    if ($action === 'register') {
        $profile = accountProfile($input);
        $account = ['id'=>uid(), 'password'=>password_hash(newAccountPassword($password), PASSWORD_DEFAULT)] + $profile;
        withAccountRegistry(function (array &$registry) use ($account): void {
            requireInput($registry['open'], 'Регистрация сейчас закрыта.');
            requireInput(accountByUsername($registry, $account['username']) === null, 'Этот логин уже занят.');
            $registry['accounts'][$account['id']] = $account;
        });
    } else {
        $account = withAccountRegistry(function (array $registry) use ($username): ?array {
            $candidate = accountByUsername($registry, $username);
            return $candidate && accountEnabled($registry, $candidate['id']) ? $candidate : null;
        });
        // Keep password verification work comparable for existing and unknown usernames.
        $valid = password_verify($password, $account['password'] ?? '$2y$10$KbQiBb49KN8YeKA3wW5HbeFzIehFs2xaSyypSm2/IaqZXUQ.8ha4e');
        requireInput($account && $valid, 'Неверный логин или пароль.');
    }
    forgetRememberedDevice();
    signInAccount($account);
    return $account;
}

function updateAccountPassword(array $account, array $input): array
{
    verifyCurrentAccountPassword($account, $input);
    $hash = password_hash(newAccountPassword($input['password'] ?? ''), PASSWORD_DEFAULT);
    forgetRememberedDevice();
    withAccountRegistry(function (array &$registry) use ($account, $hash): void {
        $id = $account['id'];
        requireInput(accountEnabled($registry, $id) && $registry['accounts'][$id]['password'] === $account['password'], 'Сессия истекла. Обновите страницу.');
        $registry['accounts'][$id]['password'] = $hash;
    });
    $account['password'] = $hash;
    signInAccount($account);
    return $account;
}

function updateAccountName(array $account, array $input): array
{
    $name = accountDisplayName($input);
    return withAccountRegistry(function (array &$registry) use ($account, $name): array {
        $id = $account['id'];
        if (!accountEnabled($registry, $id) || $registry['accounts'][$id]['password'] !== $account['password']) {
            throw new AccountUnavailable();
        }
        $registry['accounts'][$id]['name'] = $name;
        return $registry['accounts'][$id];
    });
}

function resetAccountPassword(array $administrator, string $id, array $input): void
{
    verifyCurrentAccountPassword($administrator, $input);
    $password = newAccountPassword($input['password'] ?? '');
    requireInput($password === ($input['confirmation'] ?? null), 'Введённые пароли не совпадают.');
    $hash = password_hash($password, PASSWORD_DEFAULT);
    withAccountRegistry(function (array &$registry) use ($administrator, $id, $hash): void {
        $admin = $administrator['id'];
        if ($registry['admin'] !== $admin || !accountEnabled($registry, $admin)
            || $registry['accounts'][$admin]['password'] !== $administrator['password']) {
            throw new AccountUnavailable();
        }
        requireInput($id !== $admin && isset($registry['accounts'][$id]) && empty($registry['accounts'][$id]['deleting']),
            'Выберите аккаунт пользователя для смены пароля.');
        // Sessions are bound to the old password hash and stop authenticating after this write.
        $registry['accounts'][$id]['password'] = $hash;
    });
}

function sharedGrant(array $state, string $hash): ?array
{
    $grant = $state['invites'][$hash] ?? null;
    return $grant && isset($state['wallets'][$grant['wallet']]) ? $grant : null;
}

function memberWorkspace(string $id, string $member): ?array
{
    return withAccountRegistry(function (array $registry) use ($id, $member): ?array {
        $share = $registry['shares'][$id] ?? null;
        return $share && $share['member_id'] === $member && accountEnabled($registry, $share['owner_id']) ? $share : null;
    });
}

function verifyAccountScope(array $account, ?array $share): void
{
    withAccountRegistry(function (array $registry) use ($account, $share): void {
        $id = $account['id'];
        if (!accountEnabled($registry, $id) || $registry['accounts'][$id]['password'] !== $account['password']) {
            throw new AccountUnavailable();
        }
        if ($share && (!$registry['open'] || !accountEnabled($registry, $share['owner_id'])
            || ($registry['shares'][$share['id']] ?? null) !== $share)) {
            throw new AccountUnavailable('workspace');
        }
    });
}

function joinAccountWallet(string $member, string $token, array $config): string
{
    requireInput($config['open'], 'Общие аккаунты сейчас отключены.');
    if (preg_match('/^[a-f0-9]{48}$/D', $token)) {
        $token = $config['admin'] . '.' . $token;
    }
    requireInput(preg_match('/^([a-f0-9]{24})\.([a-f0-9]{48})$/D', $token, $parts) === 1,
        'Ссылка доступа недействительна или отозвана.');
    $owner = $parts[1];
    requireInput($owner !== $member, 'Этот кошелёк уже принадлежит вам.');
    $path = accountStore($owner, $config['admin']);
    requireInput(is_file($path), 'Ссылка доступа недействительна или отозвана.');
    $hash = hash('sha256', $parts[2]);
    $grant = withStore(function (array $state) use ($hash, $path): ?array {
        requireInput(is_file($path), 'Ссылка доступа недействительна или отозвана.');
        return sharedGrant($state, $hash);
    }, $path);
    requireInput($grant !== null, 'Ссылка доступа недействительна или отозвана.');
    return withAccountRegistry(function (array &$registry) use ($member, $owner, $grant, $hash): string {
        requireInput($registry['open'] && accountEnabled($registry, $member) && accountEnabled($registry, $owner),
            'Общий кошелёк недоступен.');
        $wallet = $grant['wallet'];
        foreach ($registry['shares'] as $id => $share) {
            if ($share['member_id'] === $member && $share['owner_id'] === $owner && $share['wallet_id'] === $wallet) {
                $registry['shares'][$id]['grant_hash'] = $hash;
                return $id;
            }
        }
        $id = uid();
        $registry['shares'][$id] = ['id'=>$id,'member_id'=>$member,'owner_id'=>$owner,'wallet_id'=>$wallet,'grant_hash'=>$hash];
        return $id;
    });
}

function accountWallets(string $member, string $admin): array
{
    $groups = withAccountRegistry(function (array $registry) use ($member): array {
        $groups = [];
        if (!$registry['open']) {
            return $groups;
        }
        foreach ($registry['shares'] as $share) {
            $owner = $share['owner_id'];
            if ($share['member_id'] === $member && isset($registry['accounts'][$owner])) {
                $groups[$owner][] = $share + ['name'=>$registry['accounts'][$owner]['name']];
            }
        }
        uasort($groups, fn(array $a, array $b): int => strcmp($a[0]['name'], $b[0]['name']));
        return $groups;
    });
    $result = [];
    foreach ($groups as $owner => $shares) {
        $path = accountStore((string)$owner, $admin);
        if (!is_file($path)) {
            continue;
        }
        try {
            $wallets = withStore(function (array $state) use ($shares, $path): array {
                if (!is_file($path)) {
                    throw new AccountUnavailable('workspace');
                }
                $granted = [];
                foreach ($shares as $share) {
                    $grant = sharedGrant($state, $share['grant_hash']);
                    if ($grant && $grant['wallet'] === $share['wallet_id']) {
                        $wallet = $state['wallets'][$grant['wallet']];
                        $granted[] = ['id'=>$share['id'], 'owner'=>$share['name'], 'name'=>$wallet['name'],
                            'currency'=>$wallet['currency'], 'color'=>$wallet['color'], 'readOnly'=>$grant['readOnly'] ?? false];
                    }
                }
                return $granted;
            }, $path);
            $result = array_merge($result, $wallets);
        } catch (Throwable $error) {
            error_log('Money Manager: Could not read a shared wallet: ' . $error->getMessage());
        }
    }
    return $result;
}

function workspaceUnavailable(): void
{
    respond(['code'=>'workspace_unavailable','error'=>'Общий кошелёк недоступен.'], 403);
}

function accountRequest(string $action, string $method, array $input, array $config): array
{
    $workspace = field($_GET, 'workspace', 24);
    if ($method === 'POST' && in_array($action, ['login','register'], true)) {
        if ($action === 'register' && !$config['open']) {
            respond(['code'=>'registration_closed','error'=>'Регистрация сейчас закрыта.'], 403);
        }
        $account = accountAuthentication($action, $input);
        $workspace = '';
    } else {
        $account = signedInAccount();
    }
    if (!$account) {
        if ($method === 'POST' && $action === 'logout') {
            forgetRememberedDevice();
            unset($_SESSION['account']);
            session_regenerate_id(true);
        }
        if (($method === 'GET' && $action === 'state') || ($method === 'POST' && $action === 'logout')) {
            respond(['accounts'=>true,'registrationOpen'=>$config['open'],'role'=>'login','setup'=>false]);
        }
        respond(['code'=>'auth_required','error'=>'Войдите в приложение.'], 401);
    }
    if ($method === 'POST' && !in_array($action, ['login','register'], true)
        && ($input['accountKey'] ?? null) !== $account['username']) {
        respond(['code'=>'account_changed','error'=>'Аккаунт изменился. Обновите страницу.'], 409);
    }
    if ($method === 'POST' && $action === 'logout') {
        forgetRememberedDevice();
        unset($_SESSION['account']);
        session_regenerate_id(true);
        respond(['accounts'=>true,'registrationOpen'=>$config['open'],'role'=>'login','setup'=>false]);
    }
    if ($method === 'POST' && in_array($action, ['siteSettings','deleteAccount','resetAccountPassword'], true)) {
        if ($account['id'] !== $config['admin'] || $workspace !== '') {
            respond(['code'=>'forbidden','error'=>'Раздел доступен только администратору.'], 403);
        }
        if ($action === 'siteSettings') {
            updateAccountSetting($account['id'], openAccountSetting($input));
        } elseif ($action === 'resetAccountPassword') {
            resetAccountPassword($account, rowId($input), $input);
        } else {
            deleteAccount($account['id'], rowId($input));
        }
    }
    if ($method === 'POST' && $action === 'join') {
        $id = joinAccountWallet($account['id'], field($input, 'token'), $config);
        respond(['workspace'=>$id]);
    }
    if ($method === 'POST' && $action === 'password' && $workspace === '') {
        $account = updateAccountPassword($account, $input);
    }
    if ($method === 'POST' && $action === 'profileName') {
        if ($workspace !== '') respond(['code'=>'forbidden','error'=>'Действие доступно владельцу.'], 403);
        $account = updateAccountName($account, $input);
    }
    if ($method === 'POST' && $action === 'leaveShare') {
        withAccountRegistry(function (array &$registry) use ($workspace, $account): void {
            if (($registry['shares'][$workspace]['member_id'] ?? null) === $account['id']) {
                unset($registry['shares'][$workspace]);
            }
        });
        respond(['left'=>true]);
    }
    $share = $workspace === '' || !$config['open'] ? null : memberWorkspace($workspace, $account['id']);
    if ($workspace !== '' && !$share) {
        workspaceUnavailable();
    }
    $path = accountStore($share['owner_id'] ?? $account['id'], $config['admin']);
    if ($share && !is_file($path)) {
        workspaceUnavailable();
    }
    return [$account,$share,$path];
}


function ocrPath(): string
{
    $path = getenv('MONEY_MANAGER_TESSERACT') ?: '';
    return strpos($path, '/') === 0 && is_file($path) && is_executable($path) && function_exists('proc_open') ? $path : '';
}

function recognizeReceipt(string $url, string $binary): string
{
    requireInput($url !== '', 'Выберите фото чека.');
    $jpeg = base64_decode(substr(receipt($url), strlen('data:image/jpeg;base64,')), true);
    $filename = tempnam(sys_get_temp_dir(), 'mm-receipt-');
    if ($filename === false) {
        throw new RuntimeException('Cannot create OCR temporary file');
    }
    try {
        if (file_put_contents($filename, $jpeg) !== strlen($jpeg)) {
            throw new RuntimeException('Cannot write OCR temporary file');
        }
        $language = getenv('MONEY_MANAGER_OCR_LANG') ?: 'eng';
        $proc = proc_open([$binary, $filename, 'stdout', '-l', $language], [
            0=>['file','/dev/null','r'], 1=>['pipe','w'], 2=>['file','/dev/null','a'],
        ], $pipes);
        if (!is_resource($proc)) {
            throw new InputError('Распознавание чека временно недоступно.');
        }
        stream_set_blocking($pipes[1], false);
        $until = microtime(true) + 10;
        $output = '';
        try {
            do {
                $read = [$pipes[1]];
                $write = $except = null;
                if (stream_select($read, $write, $except, 0, 100000) > 0) {
                    $output .= stream_get_contents($pipes[1], 50000 - strlen($output));
                }
            } while (!feof($pipes[1]) && strlen($output) < 50000 && microtime(true) < $until);
        } finally {
            if (!feof($pipes[1])) {
                proc_terminate($proc, 9);
            }
            fclose($pipes[1]);
            proc_close($proc);
        }
        return $output;
    } finally {
        unlink($filename);
    }
}

$csrf = $_SESSION['csrf'];
$today = date('Y-m-d');
if (isset($_GET['api'])) {
    $method = $_SERVER['REQUEST_METHOD'];
    try {
        $input = [];
        if ($method === 'POST') {
            if (!hash_equals($csrf, $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '')) {
                respond(['code'=>'csrf_stale','error'=>'Сессия истекла. Обновите страницу.'], 403);
            }
            $raw = file_get_contents('php://input', false, null, 0, MAX_STORE + 1);
            requireInput(strlen((string)$raw) <= MAX_STORE, 'Файл слишком большой.');
            $input = json_decode((string)$raw, true, 512, JSON_THROW_ON_ERROR);
            requireInput(is_array($input), 'Проверьте формат запроса.');
        } elseif ($method !== 'GET') {
            respond(['error'=>'Метод недоступен.'], 405);
        }
        if ($method === 'GET' && ($_GET['api'] ?? '') === 'state') {
            header('X-MM-CSRF: ' . $csrf);
            header('X-MM-Build: ' . walletBuild());
        }
        $action = $method === 'POST' ? field($input, 'action') : field($_GET, 'api');
        $config = accountConfiguration();
        [$account,$share,$path] = $config['admin'] !== '' ? accountRequest($action, $method, $input, $config) : [null,null,null];
        $result = withStore(function (array &$state) use ($method, $action, $input, $account, $share): array {
            if ($account) {
                verifyAccountScope($account, $share);
            } elseif (accountConfiguration()['admin'] !== '') {
                return ['failure'=>['code'=>'account_mode_changed','error'=>'Режим аккаунтов изменился. Обновите страницу.'], 'status'=>409];
            }
            if ($share) {
                $grant = sharedGrant($state, $share['grant_hash']);
                if (!$grant || $grant['wallet'] !== $share['wallet_id']) {
                    return ['failure'=>['code'=>'workspace_unavailable','error'=>'Общий кошелёк недоступен.'], 'status'=>403];
                }
                [$role,$scope,$canEdit] = ['guest', $grant['wallet'], !($grant['readOnly'] ?? false)];
            } else {
                [$role,$scope,$canEdit] = $account ? ['owner','',true] : role($state);
            }
            $accountAuth = $account && !$share && in_array($action, ['login','register','password','profileName','siteSettings','deleteAccount','resetAccountPassword'], true);
            $extra = [];
            if ($action === 'ocr' && $method === 'POST' && $canEdit && ocrPath() !== '') {
                return ['ocrRequest'=>field($input, 'receipt', 450_000)];
            }
            if ($method === 'GET' && $action === 'state' && $role === 'login') {
                return ['role'=>$role, 'setup'=>$state['password'] === ''];
            }
            if (!$account && $action === 'login' && $method === 'POST') {
                $password = field($input, 'password', 72);
                if ($state['password'] === '') {
                    requireInput(preg_match('/^.{10,}$/usD', $password) === 1, 'Пароль должен содержать минимум 10 символов.');
                    $state['password'] = password_hash($password, PASSWORD_DEFAULT);
                    unset($state['setupHash']);
                } else {
                    $now = time();
                    $attempts = array_filter($state['loginAttempts'] ?? [], fn($attempt) => $attempt['until'] > $now);
                    $key = hash_hmac('sha256', $_SERVER['REMOTE_ADDR'] ?? '', $state['password']);
                    $attempt = $attempts[$key] ?? ['until'=>$now+300, 'count'=>0];
                    if ($attempt['count'] >= 8) {
                        return ['loginError'=>'Слишком много попыток. Повторите вход через несколько минут.'];
                    }
                    if (!password_verify($password, $state['password'])) {
                        $attempt['count']++;
                        $attempts[$key] = $attempt;
                        $state['loginAttempts'] = array_slice($attempts, -500, null, true);
                        return ['loginError'=>'Неверный пароль.'];
                    }
                    unset($attempts[$key]);
                    $state['loginAttempts'] = $attempts;
                }
                forgetRememberedDevice();
                signInOwner($state['password']);
                $role = 'owner';
                $scope = '';
                $canEdit = true;
            } elseif (!$account && $action === 'join' && $method === 'POST') {
                $hash = hash('sha256', field($input, 'token'));
                requireInput(isset($state['invites'][$hash]), 'Ссылка доступа недействительна или отозвана.');
                if ($role !== 'owner') {
                    session_regenerate_id(true);
                    $_SESSION['invite'] = $hash;
                    [$role,$scope,$canEdit] = role($state);
                }
            } elseif (!$account && $action === 'logout' && $method === 'POST') {
                forgetRememberedDevice();
                unset($_SESSION['owner'], $_SESSION['invite']);
                session_regenerate_id(true);
                return ['role'=>'login','setup'=>false];
            } elseif ($role === 'login') {
                return ['failure'=>['code'=>'auth_required','error'=>'Войдите в приложение.'], 'status'=>401];
            } elseif ($method === 'POST' && $action === 'rememberDevice') {
                if ($role !== 'owner') {
                    return ['failure'=>['code'=>'forbidden','error'=>'Раздел доступен владельцу.'], 'status'=>403];
                }
                requireInput(is_bool($input['enabled'] ?? null), 'Проверьте длину и формат полей.');
                if ($input['enabled']) {
                    rememberDevice($account['id'] ?? 'owner', $account['password'] ?? $state['password']);
                } else {
                    forgetRememberedDevice();
                    // Keep a regular browser session when the user turns off a remembered sign-in.
                    if ($account) {
                        signInAccount($account);
                    } else {
                        signInOwner($state['password']);
                    }
                }
            } elseif ($method === 'POST' && !$accountAuth) {
                if (!$canEdit) {
                    return ['failure'=>['code'=>'forbidden','error'=>'Доступ по ссылке разрешён только для просмотра.'], 'status'=>403];
                }
                if (!is_int($input['version'] ?? null) || $input['version'] !== $state['version']) {
                    return ['failure'=>['code'=>'version_conflict',
                        'error'=>'Данные изменились на другом экране. Обновите страницу и повторите.'], 'status'=>409];
                }
                if ($action === 'importPreview') {
                    requireInput($role === 'owner', 'Раздел доступен владельцу.');
                    return ['preview'=>CSVImport($input, $state, true)];
                }
                if ($action === 'siteSettings') {
                    if ($role !== 'owner' || $account) {
                        return ['failure'=>['code'=>'forbidden','error'=>'Раздел доступен только администратору.'], 'status'=>403];
                    }
                    initializeAdministrator($state['password'], $input);
                    return ['reload'=>true];
                } elseif ($action === 'profileName') {
                    requireInput($role === 'owner', 'Действие доступно владельцу.');
                    $state['profileName'] = accountDisplayName($input);
                } elseif ($action === 'password') {
                    requireInput($role === 'owner' && password_verify(field($input, 'current', 72), $state['password']),
                        'Текущий пароль неверен.');
                    $password = field($input, 'password', 72);
                    requireInput(preg_match('/^.{10,}$/usD', $password) === 1, 'Пароль должен содержать минимум 10 символов.');
                    $state['password'] = password_hash($password, PASSWORD_DEFAULT);
                    $state['loginAttempts'] = [];
                    forgetRememberedDevice();
                    signInOwner($state['password']);
                } else {
                    if ($share && $action === 'transaction') {
                        $category = field($input, 'category', 100, 'other');
                        requireInput(isset(scopedCategories($state, $scope)[$category]), 'Выберите категорию операции.');
                    }
                    $extra = applyChange($action, $input, $state, $scope);
                    if ($account && isset($extra['token'])) {
                        $extra['token'] = $account['id'] . '.' . $extra['token'];
                    }
                }
                $state['version']++;
            }
            syncSchedules($state);
            if ($method === 'GET' && $action === 'storage') {
                if ($role !== 'owner' || $account) {
                    return ['failure'=>['code'=>'forbidden','error'=>'Раздел доступен владельцу.'], 'status'=>403];
                }
                return ['path'=>storagePath()];
            }
            if ($method === 'GET' && $action === 'backup') {
                if ($role !== 'owner') {
                    return ['failure'=>['code'=>'forbidden','error'=>'Раздел доступен владельцу.'], 'status'=>403];
                }
                $copy = $state;
                unset($copy['invites'], $copy['password'], $copy['version'], $copy['loginAttempts'], $copy['setupHash']);
                return ['download'=>$copy];
            }
            if ($method === 'GET' && $action === 'receipt') {
                $row = $state['transactions'][field($_GET, 'id')] ?? null;
                requireInput($row && $row['receipt'] && ($role === 'owner' || ($row['wallet'] === $scope && $row['type'] !== 'transfer')),
                    'Фото чека недоступно.');
                return ['receipt'=>$row['receipt']];
            }
            if ($role === 'owner') {
                $extra['remembered'] = remembersAccount($account['id'] ?? 'owner', $account['password'] ?? $state['password']);
            }
            return compact('role','scope','canEdit') + $extra + ['data'=>publicState($state, $role, $scope, (bool)$account), 'today'=>date('Y-m-d'), 'ocr'=>$canEdit && ocrPath() !== ''];
        }, $path);
        if (isset($result['failure'])) {
            respond($result['failure'], $result['status']);
        }
        if (isset($result['loginError'])) {
            respond(['error'=>$result['loginError']], 422);
        }
        if (isset($result['ocrRequest'])) {
            session_write_close();
            respond(['text'=>recognizeReceipt($result['ocrRequest'], ocrPath())]);
        }
        if (isset($result['download'])) {
            header('Content-Disposition: attachment; filename="money-manager-' . $today . '.json"');
            respond($result['download']);
        }
        if (isset($result['receipt'])) {
            header('Content-Type: image/jpeg');
            echo base64_decode(substr($result['receipt'], strlen('data:image/jpeg;base64,')), true);
            exit;
        }
        if ($account && isset($result['data'])) {
            $config = accountConfiguration();
            $result += ['accounts'=>true,'account'=>['name'=>$account['name'],'username'=>$account['username']],
                'workspace'=>$share['id'] ?? '', 'registrationOpen'=>$config['open']];
            if (!$share) {
                $result['shared'] = accountWallets($account['id'], $config['admin']);
                if ($account['id'] === $config['admin']) {
                    $result['administration'] = administratorOverview($account['id']);
                }
            }
        } elseif (($result['role'] ?? '') === 'owner') {
            $result['administration'] = ['open'=>false,'count'=>1,'accounts'=>[]];
        }
        respond($result);
    } catch (AccountUnavailable $error) {
        if ($error->getMessage() === 'workspace') {
            workspaceUnavailable();
        }
        respond(['code'=>'auth_required','error'=>'Войдите в приложение.'], 401);
    } catch (InputError|JsonException $error) {
        respond(['error'=>$error instanceof InputError ? $error->getMessage() : 'Не удалось прочитать JSON.'], 422);
    } catch (Throwable $error) {
        error_log('Money Manager: ' . $error->getMessage());
        respond(['error'=>'Хранилище недоступно. Проверьте путь MONEY_MANAGER_DATA и права записи на сервере.'], 503);
    }
}
?>
<!doctype html>
<html lang="<?= language() ?>" data-theme="dark" data-accent="brand">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-title" content="MyWorld Money">
<meta name="theme-color" content="#000000">
<script>
const walletAppearance = (() => {
  const key = 'myworld.wallet.appearance:' + location.pathname;
  const systemTheme = matchMedia('(prefers-color-scheme:light)');
  const accents = <?= jsonText(COLORS) ?>;
  const normalize = value => ({
    theme:['dark','light','auto'].includes(value?.theme) ? value.theme : 'dark',
    accent:accents.includes(value?.accent) ? value.accent : 'brand'
  });
  let saved = normalize(null);
  try { saved = normalize(JSON.parse(localStorage.getItem(key))); } catch {}

  function apply(settings, remember = false) {
    const appearance = settings ? normalize(settings) : saved;
    if (remember && (appearance.theme !== saved.theme || appearance.accent !== saved.accent)) {
      saved = appearance;
      try { localStorage.setItem(key, JSON.stringify(saved)); } catch {}
    }
    const light = appearance.theme === 'light' || (appearance.theme === 'auto' && systemTheme.matches);
    document.documentElement.dataset.theme = light ? 'light' : 'dark';
    document.documentElement.dataset.accent = appearance.accent;
    document.querySelector('[name=theme-color]').content = light ? '#f2f2f7' : '#000000';
  }
  apply();
  return { apply, systemTheme };
})();
</script>
<meta name="csrf" content="<?= htmlspecialchars($csrf, ENT_QUOTES, 'UTF-8') ?>">
<meta name="wallet-build" content="<?= walletBuild() ?>">
<link rel="icon" type="image/png" sizes="32x32" href="?app-icon=32&amp;v=<?= APP_ICON_VERSION ?>">
<link rel="manifest" href="?manifest=1&amp;v=<?= APP_ICON_VERSION ?>">
<link rel="apple-touch-icon" sizes="180x180" href="?app-icon=180&amp;v=<?= APP_ICON_VERSION ?>">
<link rel="apple-touch-startup-image" href="?app-startup=1" media="(orientation: portrait)">
<title>MyWorld Money</title>
<style>
/* ============================================================================
   openGym — design system
   ----------------------------------------------------------------------------
   Rebuilt around four rules, each aimed at a specific "generated" tell in the
   previous sheet:

   1. ONE TYPE SCALE, MOSTLY REGULAR WEIGHT. The old sheet set font-weight 700/800
      on nearly every element, which flattens hierarchy — when everything shouts,
      position is the only cue left. Here weight carries meaning: 600 for a title,
      400 for its content, and size does the rest.
   2. A NEUTRAL SURFACE RAMP. Cards are near-neutral greys a few points apart, not
      saturated blue-greys. Colour is spent only on the accent and on status.
   3. HAIRLINES, NOT BORDERS. Separators are sub-pixel and inset past the icon
      rail, so a list reads as one object instead of a stack of outlined boxes.
   4. MOTION THAT ACKNOWLEDGES, NOT ANIMATES. Presses scale ~2%, transitions run
      140–220ms on an ease-out curve. Nothing bounces or slides for decoration.
   ========================================================================== */

/* ---------------------------------------------------------------- tokens -- */
:root {
  /* surfaces — dark is the default */
  --bg:        #000000;
  --bg-el:     #0e0e10;   /* elevated backdrop (sheets, bars) */
  --surface:   #1c1c1e;   /* card / grouped-list fill */
  --surface-2: #2c2c2e;   /* pressed + nested fill */
  --surface-3: #3a3a3c;   /* controls (segmented track, switch off) */
  /* Things that float over the page (the tour bubble, a dialog, the rest timer, a chart's tooltip,
     the back-to-top button): one step lighter than a card and edged with a hairline of light, so
     in the dark theme they read as lifted rather than as one more card under a shadow you cannot
     see on black (redesign 1.4.5, P11). In the light theme white with the shadow does that. */
  --surface-raised: #2c2c2e;
  --raised-line: rgba(255,255,255,.09);

  /* text */
  --label:     #ffffff;
  --label-2:   rgba(235,235,245,.60);
  --label-3:   rgba(235,235,245,.32);
  --label-4:   rgba(235,235,245,.18);
  --label-dim: rgba(235,235,245,.55);   /* .50 was 4.1:1 on a dialog's #2c2c2e; .55 is 4.7:1 there */

  /* lines */
  --sep:       rgba(84,84,88,.60);
  --sep-op:    rgba(84,84,88,.34);   /* for edges sitting over blur */
  --hair:      .5px;

  /* system palette (iOS dark values) */
  --blue:#0a84ff; --green:#30d158; --red:#ff453a; --orange:#ff9f0a;
  --yellow:#ffd60a; --teal:#40c8e0; --indigo:#5e5ce6; --pink:#ff375f;
  --purple:#bf5af2; --mint:#63e6e2; --brown:#ac8e68; --grey:#8e8e93;

  /* accent (per-account, synced) */
  --lime-accent:#a3e635;
  --acc:  var(--green);
  --acc-2:#248a3d;
  --on-acc:#000000;
  --acc-soft: color-mix(in srgb, var(--acc) 16%, transparent);
  --acc-line: color-mix(in srgb, var(--acc) 38%, transparent);
  /* The accent as text, an icon or a focus ring: the accent itself in the dark theme. In the light
     theme the presets' fills (#34c759 green, #ff9500 orange, #ffcc00 yellow) are 2:1 on the page,
     so every accent-coloured word (Add set, Next, the progression line, links) takes a darker
     shade of the same hue that reaches 4.5:1 (design review 1.4.5). Fills keep --acc. */
  --acc-ink: var(--acc);

  /* geometry */
  --r-sm:8px; --r:12px; --r-lg:16px; --r-xl:22px; --r-card:14px;
  --pad:16px;
  --icon-stroke:1.7;

  /* type scale (redesign 1.4.5, P1): the iPhone's text styles, in rem so a browser's text size
     and zoom scale the words and the layout around them together. Every text size in the sheets
     and the views is one of these; what stays in px is a glyph (an icon's size) or a display
     figure inside a fixed box (the timer, a tile's number). Size, leading and tracking move as a
     set: tighter as the type grows, a hair looser as it shrinks (APPLE §15). */
  --fs-caption2:.6875rem;  /* 11: tab labels, badges */
  --fs-caption:.75rem;     /* 12: meta, axis text, small labels */
  --fs-footnote:.8125rem;  /* 13: subtitles, the small line over a title */
  --fs-subhead:.9375rem;   /* 15: secondary lines, values */
  --fs-callout:1rem;       /* 16: titles in dense lists, inputs */
  --fs-body:1.0625rem;     /* 17: body and row titles */
  --fs-title3:1.25rem;     /* 20: card titles, an exercise name */
  --fs-title2:1.375rem;    /* 22: a lead line */
  --fs-large:2.125rem;     /* 34: the page title (30 on a narrow phone, below) */
  --lh-tight:1.06; --lh-title:1.2; --lh-body:1.29; --lh-small:1.38;
  --ls-large:-.028em; --ls-title:-.021em; --ls-body:-.01em; --ls-small:-.004em;

  /* motion */
  --ease:cubic-bezier(.32,.72,0,1);
  --fast:140ms; --med:220ms;
  /* Pressed states (P13), one rule per tier, so a press feels the same wherever it lands:
     - rows (.item, .lrow.tap, .menu-item) fill with --press-fill and do not move: the iPhone's
       highlight for a table cell;
     - controls (.btn, .chip, a segment, a stepper) scale to --press-scale, and the small round
       ones (.iconbtn, a set's tick, a swatch) to --press-scale-sm, which reads at 30 px;
     - cards (.card.tappable, and a .card.tap-host when its primary is pressed) scale less,
       --press-scale-card, because they are larger.
     All of them answer on pointer-down within --fast, on --ease (EMIL: 100-160 ms press feedback,
     scale .95-.98; APPLE §1: feedback on touch-down, never on release). */
  --press-scale:.97; --press-scale-sm:.92; --press-scale-card:.985;
  --press-fill:var(--surface-2);
  /* Kept apart on purpose: a switch stretches its knob (the iPhone's own press), the tab bar's
     start button scales its disc, and a control that already sits on --surface-2 (the timer's
     buttons, a set's go button, the today row) fills one step further, to --surface-3. */

  /* The system bars the page is drawn under. env() is all a browser and the iOS app give; the
     Android WebView reports only the camera cutout there, and on Android 15, which draws the app
     under the status and navigation bars, the app passes the bars themselves as --native-sat and
     --native-sab (MainActivity.java). The larger one wins, so a WebView that learns to report
     the bars does not count them twice. */
  --sab:max(env(safe-area-inset-bottom,0px),var(--native-sab,0px));
  --sat:max(env(safe-area-inset-top,0px),var(--native-sat,0px));
  /* height of the connection indicator under the status bar, 0 while there is none — set by
     components/SyncBanner.jsx. Whatever starts at the top of the screen starts below it. */
  --conn:0px;
}

:root[data-theme="light"] {
  --lime-accent:#84cc16;
  --bg:        #f2f2f7;
  --bg-el:     #f7f7fa;
  --surface:   #ffffff;
  --surface-2: #ececef;
  --surface-3: #e3e3e8;
  --surface-raised: #ffffff;
  --raised-line: rgba(60,60,67,.10);

  --label:     #000000;
  /* .75, not the system's .60: at .60 the secondary text was 3.5:1 on a white card and 3.2:1 on
     the grey page, under the 4.5:1 that 13-15px text needs. .75 is 5.2:1 and 4.9:1, still
     plainly the second voice next to the black (design review 1.4.5). */
  --label-2:   rgba(60,60,67,.75);
  --label-3:   rgba(60,60,67,.30);
  --label-4:   rgba(60,60,67,.16);
  --label-dim: var(--label-2);

  --sep:       rgba(60,60,67,.29);
  --sep-op:    rgba(60,60,67,.20);

  --blue:#007aff; --green:#34c759; --red:#ff3b30; --orange:#ff9500;
  --yellow:#ffcc00; --teal:#30b0c7; --indigo:#5856d6; --pink:#ff2d55;
  --purple:#af52de; --mint:#00c7be; --brown:#a2845e; --grey:#8e8e93;
  --acc-2:#248a3d;
  --on-acc:#ffffff;
}

/* The brand's own green, the logo's #a3e635 (1.4.5, the default for a new profile). Far lighter than
   the system colours, so everything filled with it carries the brand's near-black (#0c0e12, 12.8:1)
   and a switch's white knob gets its hairline ring. With this accent the status green (a done day,
   a tick, the green settings tiles) is the same green, so the screen shows one green, not two; a
   glyph on a green tile turns dark with it (--on-green, below). In the light theme the fill steps to
   #84cc16, the next shade of the same lime, which still reads on white, and text takes #4a7a0e
   (4.6:1 on the page, 5.2:1 on a card). */
:root[data-accent="brand"] { --acc:var(--lime-accent); --acc-2:#84cc16; --on-acc:#0c0e12; --knob-ring:rgba(0,0,0,.28); --green:var(--lime-accent); --on-green:#0c0e12 }
:root[data-theme="light"][data-accent="brand"] { --acc-2:#65a30d; --green-ink:#4a7a0e; --win-ink:#4a7a0e }
/* the other accents: Apple's system colours, so a recolour never looks off-system */
:root[data-accent="lime"]  { --acc:var(--green);  --acc-2:#248a3d; --on-acc:#000 }
:root[data-accent="sky"]   { --acc:var(--blue);   --acc-2:#0060df; --on-acc:#fff }
:root[data-accent="orange"]{ --acc:var(--orange); --acc-2:#c76b00; --on-acc:#000 }
:root[data-accent="violet"]{ --acc:var(--purple); --acc-2:#8944ab; --on-acc:#fff }
:root[data-accent="pink"]  { --acc:var(--pink);   --acc-2:#d70036; --on-acc:#fff }
:root[data-accent="red"]   { --acc:var(--red);    --acc-2:#d70015; --on-acc:#fff }
:root[data-accent="teal"]  { --acc:var(--teal);   --acc-2:#0071a4; --on-acc:#000 }
:root[data-accent="gold"]  { --acc:var(--yellow); --acc-2:#b25000; --on-acc:#000; --knob-ring:rgba(0,0,0,.28) }
/* --acc-ink in the light theme, per preset: 4.5:1 or better on both --bg (#f2f2f7) and white. A
   colour of the user's own gets its --acc-ink inline from lib/accent.js (inkIn), to the same 4.5:1
   in both themes (redesign 1.4.5, P12). */
:root[data-theme="light"][data-accent="brand"] { --acc-ink:#4a7a0e }
:root[data-theme="light"][data-accent="lime"]  { --acc-ink:#1a7f37 }
:root[data-theme="light"][data-accent="sky"]   { --acc-ink:#0062cc }
:root[data-theme="light"][data-accent="orange"]{ --acc-ink:#a85200 }
:root[data-theme="light"][data-accent="violet"]{ --acc-ink:#8944ab }
:root[data-theme="light"][data-accent="pink"]  { --acc-ink:#d70036 }
:root[data-theme="light"][data-accent="red"]   { --acc-ink:#d70015 }
:root[data-theme="light"][data-accent="teal"]  { --acc-ink:#0071a4 }
:root[data-theme="light"][data-accent="gold"]  { --acc-ink:#8f5e00 }
/* Label colour on a filled accent button is picked per accent by measured contrast,
   not by taste. Button text is 17px/600, so the AA bar is 3:1 (large text). White on
   the light-theme green is 2.22:1 and on teal 2.57:1 — both fail, and green is the
   DEFAULT accent, so every primary button in light mode was failing. Black scores
   9.46 / 8.16 there. Blue, purple, pink and red keep white (3.5–4.1:1), which both
   passes and matches the platform convention. */
:root[data-theme="light"][data-accent="lime"],
:root[data-theme="light"][data-accent="teal"]  { --on-acc:#000 }
:root[data-theme="light"][data-accent="brand"] { --on-acc:#0c0e12 }
:root[data-theme="light"][data-accent="sky"],
:root[data-theme="light"][data-accent="violet"],
:root[data-theme="light"][data-accent="pink"],
:root[data-theme="light"][data-accent="red"]   { --on-acc:#fff }
/* Selected text and the text caret wear the accent too (#980), in both themes. The highlight is the
   38 % accent line, so the text on it stays the text colour and reads in light and dark alike;
   old Safari without color-mix() gets --acc-line's own stand-in (the @supports block below). The
   Android app's native selection handles follow it from the native side (BarIconsPlugin). */
::selection{background:var(--acc-line);color:inherit}
:root{caret-color:var(--acc-ink)}
input,textarea,[contenteditable]{caret-color:var(--acc-ink)}

/* Increase Contrast (iOS, macOS) and the other platforms' high-contrast settings. Apple's HIG
   asks custom colours to supply a "significantly more differentiated increased contrast option";
   the system colours below are the increased-contrast values from its colour table. Secondary
   text and hairlines get firmer too, since those are what fade first. The brighter dark-theme
   accents fall under 3:1 with white on a filled button (blue 2.2:1, red 2.9:1), so every accent
   takes black text there; the darker light-theme ones keep the inks chosen above. */
@media (prefers-contrast: more){
  :root{
    --blue:#5cb8ff; --green:#4ad968; --red:#ff6165; --orange:#ffa056;
    --yellow:#fedf43; --teal:#3bddec; --indigo:#a7aaff; --pink:#ff8ac4;
    --purple:#ea8dff; --mint:#54dfcb; --brown:#dba679; --grey:#aeaeb2;
    --label-2:rgba(235,235,245,.78); --label-3:rgba(235,235,245,.55); --label-4:rgba(235,235,245,.36);
    --label-dim:rgba(235,235,245,.66);
    --sep:rgba(84,84,88,.95); --sep-op:rgba(84,84,88,.8);
  }
  :root:not([data-theme="light"]){ --on-acc:#000 }
  :root[data-theme="light"]{
    --blue:#1e6ef4; --green:#008932; --red:#e9152d; --orange:#c55300;
    --yellow:#a16a00; --teal:#008198; --indigo:#564ade; --pink:#e7124d;
    --purple:#b02fc2; --mint:#008575; --brown:#956d51; --grey:#6c6c70;
    --label-2:rgba(60,60,67,.82); --label-3:rgba(60,60,67,.6); --label-4:rgba(60,60,67,.4);
    --label-dim:var(--label-2);
    --sep:rgba(60,60,67,.6); --sep-op:rgba(60,60,67,.5);
  }
  /* The brand's green keeps its own shades; its words go one step deeper (7:1 on white). */
  :root[data-theme="light"][data-accent="brand"]{ --green-ink:#3f6212; --acc-ink:#3f6212; --win-ink:#3f6212 }
}

/* ---------------------------------------------------------------- reset -- */
*{margin:0;padding:0;box-sizing:border-box;-webkit-tap-highlight-color:transparent}
/* Native controls (date and time pickers, scrollbars) follow the theme instead of drawing light on dark. */
:root{color-scheme:dark}
:root[data-theme="light"]{color-scheme:light}
html{
  /* 100%, not 16px: the reader's own text size is the root every rem in the type scale grows from (P1). */
  font-size:100%;background:var(--bg);overscroll-behavior:none;overflow-x:clip;
  -webkit-text-size-adjust:100%;
}
body{
  background:var(--bg);color:var(--label);
  font-family:-apple-system,BlinkMacSystemFont,'SF Pro Text','SF Pro Display','Segoe UI',Roboto,system-ui,sans-serif;
  font-size:var(--fs-body);line-height:var(--lh-body);letter-spacing:var(--ls-body);
  min-height:100vh;min-height:100dvh;overscroll-behavior-y:none;overflow-x:clip;
  -webkit-font-smoothing:antialiased;-moz-osx-font-smoothing:grayscale;
  touch-action:manipulation;
  font-variant-numeric:tabular-nums;
}
/* Opened from the Home Screen on iOS 26 the page is laid out one status bar short of the screen it
   is drawn on (WebKit bug 301108: viewport-fit=cover with the black-translucent status bar puts the
   content under the bar but sizes the viewport as if it stopped there), so anything fixed to the
   bottom (the tab bar) floats the top inset above the edge, 62px on an iPhone 17 Pro Max, with
   bare background under it. iOS grows the viewport once the page is dragged or a taller page is
   shown, and shrinks it again when a keyboard closes. A body at least as tall as the large
   viewport, which in an installed app is the whole screen, keeps the viewport full from the first
   frame. Installed apps only: in a Safari tab 100lvh is the toolbars' height taller than the page
   you can see, and a short page would scroll under them. */
@media (display-mode: standalone){body{min-height:100lvh}}
button{font:inherit;color:inherit;background:none;border:none;cursor:pointer;letter-spacing:inherit}
input,select,textarea{font:inherit;color:var(--label);letter-spacing:inherit}
img{max-width:100%}
a{color:var(--acc-ink);text-decoration:none}
:focus{outline:none}
:focus-visible{outline:2.5px solid var(--acc-ink);outline-offset:2px;border-radius:6px}
button,.chip,.tile,.item,.wday,.cal-d,.swatch,.hm-c,.lrow,.seg button,.stp button,.sld
{-webkit-user-select:none;user-select:none}
/* Text inside a row that gets typed somewhere else (the Zepp pairing code and address): a long
   press selects it, the copy button beside it is the quick way. */
.lrow .zepp-copyable{-webkit-user-select:text;user-select:text;-webkit-touch-callout:default}
.lrow .zepp-copyable+.btn.sm,.lrow-m+.btn.sm{margin-inline-start:8px;flex:none}

/* icons inherit colour and optical size from their context */
.icn{
  width:1em;height:1em;flex:none;display:block;
  fill:none;stroke:currentColor;stroke-width:var(--icon-stroke);
  stroke-linecap:round;stroke-linejoin:round;
}

@media (prefers-reduced-motion: reduce){*{animation:none!important;transition:none!important}}

/* A glyph (components/Glyph.jsx): openGym's icon by default, the system emoji with Settings →
   Icons on Emoji (data-icons on <html>, set by App.jsx). Both sit in the page, one shows. */
.glyph{display:inline-flex;align-items:center;vertical-align:-.125em;line-height:1}
.glyph > svg{display:block}
.glyph-e{display:none;font-style:normal}
:root[data-icons="emoji"] .glyph-e{display:inline}
:root[data-icons="emoji"] .glyph > svg{display:none}
/* The streak flame and the medals (components/Streak.jsx) carry their emoji inside the svg. */
:root[data-icons="emoji"] .glyph-svg > :not(.glyph-e){display:none}

/* ------------------------------------------------------------ type scale -- */
/* The roles are the --fs-* tokens at the top. These classes carry a role's size, leading and
   tracking as one set, for text that has no component rule of its own (P1, redesign 1.4.5: the
   views used to type 15 different sizes inline). Weight stays with the element. */
.t-caption{font-size:var(--fs-caption);line-height:1.33;letter-spacing:0}
.t-footnote{font-size:var(--fs-footnote);line-height:var(--lh-small);letter-spacing:var(--ls-small)}
.t-subhead{font-size:var(--fs-subhead);line-height:1.33;letter-spacing:var(--ls-body)}
.t-body{font-size:var(--fs-body);line-height:var(--lh-body);letter-spacing:var(--ls-body)}
.t-title3{font-size:var(--fs-title3);line-height:var(--lh-title);letter-spacing:var(--ls-title)}
.t-title2{font-size:var(--fs-title2);line-height:var(--lh-title);letter-spacing:var(--ls-title)}
.t-large{font-size:var(--fs-large);line-height:var(--lh-tight);letter-spacing:var(--ls-large)}

/* .dim is the quiet text (footnotes, "average effort", dates in a list): --label-dim, which holds
   4.5:1 on a card. It was --label-3, the system's tertiary grey, 2.4:1 to 2.7:1, and over 200 lines
   of real text used it (design review 1.4.5). The light theme has no room for a third grey that
   reads, so there it is the secondary one; --label-3 stays for placeholders, disabled things and
   hairline icons, which are not text to read. */
.muted{color:var(--label-2)} .dim{color:var(--label-dim)}
.small{font-size:var(--fs-footnote);line-height:var(--lh-small)}
.accent{color:var(--acc-ink)}
.capitalize{text-transform:capitalize}
/* exercise names and body-part/equipment terms arrive lowercase from the dataset,
   so tags and chips capitalise by default. Anything that is a unit or a sentence opts
   back out — blanket-capitalising turned "60 kg" into "60 Kg" and a whole hint into
   Title Case. The compound selectors are needed: .tag/.chip come later in this file
   and would otherwise win on source order. */
.nocap,.tag.nocap,.chip.nocap{text-transform:none}

/* ---------------------------------------------------------------- layout -- */
#app{
  padding:calc(var(--sat) + var(--conn) + 8px) var(--pad) calc(88px + var(--sab));
  max-width:560px;margin:0 auto;
}
/* Android 15 with the keyboard up: room to scroll the last field on a page above the keys.
   The tab bar stays where it is, under the keyboard, rather than riding up on it. */
:root[data-native-kb] #app,:root[data-native-kb] body.resting #app,:root[data-native-kb] body.no-tabbar.resting #app{padding-bottom:calc(88px + var(--native-kb))}
/* Keep the last workout controls clear of the mobile overlays without adding a second
   screenful of blank scroll space. The stacked rest timer needs the larger reserve. */
body.resting #app{padding-bottom:calc(166px + var(--sab))}
/* The workout screen has no tab bar (App.jsx): only the docked rest bar, when it is there. */
body.no-tabbar #app{padding-bottom:calc(24px + var(--sab))}
body.no-tabbar.resting #app{padding-bottom:calc(96px + var(--sab))}
.workout-end-spacer{height:0}
/* The end of a workout (Workout.jsx, P3): Add exercise and the session note as one inset list. */
.wk-end{margin-top:2px}
.wk-end-row{min-height:46px}
.wk-end-i{flex:none;font-size:var(--fs-title3);color:var(--label-2)}
.wk-end-row.acc,.wk-end-row.acc .wk-end-i{color:var(--acc-ink)}
.wk-end-row.has-note .wk-end-i{color:var(--gold-ink)}
.wk-end-note{display:-webkit-box;-webkit-box-orient:vertical;-webkit-line-clamp:2;line-clamp:2;overflow:hidden;overflow-wrap:anywhere}
.wk-end .lrow+.lrow::before{inset-inline-start:46px}
@keyframes viewfade{from{opacity:0;transform:translateY(4px)}to{opacity:1;transform:none}}
#app > .page.vfade{animation:viewfade var(--med) var(--ease)}
/* Drilling into a settings page and back (App.jsx pageMotion): the iPhone's own push and pop.
   The page slides, the window never scrolls sideways while it does. */
/* Only the page moves: no background and no edge shadow, not even during the slide. The page sits
   inside #app's side padding and is only as tall as its rows, so either one drew a floating, inset
   box: for as long as the page was open in 1.4.3, and for the length of the slide in build 45. */
@keyframes viewpush{from{transform:translateX(100%)}to{transform:none}}
@keyframes viewpop{from{transform:translateX(-28%);opacity:.7}to{transform:none;opacity:1}}
#app > .page.vpush{animation:viewpush .38s cubic-bezier(.32,.72,0,1)}
#app > .page.vpop{animation:viewpop .34s cubic-bezier(.32,.72,0,1)}
[dir="rtl"] #app > .page.vpush{animation-name:viewpush-rtl}
[dir="rtl"] #app > .page.vpop{animation-name:viewpop-rtl}
@keyframes viewpush-rtl{from{transform:translateX(-100%)}to{transform:none}}
@keyframes viewpop-rtl{from{transform:translateX(28%);opacity:.7}to{transform:none;opacity:1}}
#app:has(> .page.vpush),#app:has(> .page.vpop){overflow-x:clip}
/* The page an edge swipe back returns to (App.jsx Page `under`, lib/edge-swipe-back.js): laid
   out where #app lays out a page, fixed under the current one, at the scroll position it was
   left at (.page-in is moved up by it), hidden until the finger has committed to the swipe. */
#app > .page.under{
  position:fixed;top:0;left:0;right:0;bottom:0;z-index:0;overflow:hidden;
  padding:inherit;max-width:inherit;margin:0 auto;
  visibility:hidden;pointer-events:none;will-change:transform;
}

/* Connection indicator (components/SyncBanner.jsx): pinned under the status bar for as long as
   the app is not connected to a server. It carries the page's own ground and blur, like the
   pinned workout header, so rows scrolling under it read as under it; --conn is the height of
   its row, which #app and the pinned headers leave free. Above those headers (20, 40), below the
   tab bar (50), the timer and every sheet. The sentence is never cut: its last words are the ones
   that say the changes are kept, so a narrow phone gets a third line rather than an ellipsis. */
.conn-bar{
  position:fixed;inset-inline-start:0;inset-inline-end:0;top:0;z-index:45;
  padding:var(--sat) var(--pad) 0;
  background:var(--bg);background:color-mix(in srgb,var(--bg) 94%,transparent);
  -webkit-backdrop-filter:saturate(180%) blur(10px);backdrop-filter:saturate(180%) blur(10px);
}
.conn-row{max-width:560px;margin:0 auto;padding:6px 0}
.conn{
  display:flex;align-items:center;gap:9px;width:100%;text-align:start;min-height:34px;
  padding-block:6px;padding-inline:12px 8px;border-radius:var(--r);
  background:linear-gradient(rgba(255,214,10,0.16),rgba(255,214,10,0.16)),var(--surface);background:color-mix(in srgb,var(--yellow) 16%,var(--surface));color:var(--label);font-size:var(--fs-footnote);line-height:1.3;
}
.conn .icn{flex:none;font-size:var(--fs-callout);color:var(--label-2)}
.conn-t{flex:1;min-width:0;overflow-wrap:break-word}
.conn-a{flex:none;padding:4px 10px;border-radius:99px;background:var(--surface-3);font-weight:600;white-space:nowrap}
button.conn:active{filter:brightness(1.12)}
.conn-bar.off .conn{background:var(--surface);background:color-mix(in srgb,var(--label-3) 18%,var(--surface))}
.conn-bar.bad .conn{background:linear-gradient(rgba(255,69,58,0.16),rgba(255,69,58,0.16)),var(--surface);background:color-mix(in srgb,var(--red) 16%,var(--surface))}
.conn-bar.bad .conn .icn{color:var(--red)}
/* a deliberate local setup: said, not flagged — one small line, no fill */
.conn-bar.quiet .conn-row{padding:2px 0 4px}
.conn-bar.quiet .conn{min-height:26px;padding-block:2px;padding-inline:4px 2px;background:none;color:var(--label-2);font-size:var(--fs-caption);gap:6px}
.conn-bar.quiet .conn .icn{font-size:var(--fs-footnote);color:var(--label-3)}
.conn-bar.quiet .conn-a{padding:2px 9px;font-size:var(--fs-caption);color:var(--acc-ink);background:var(--acc-soft)}
/* light: the green ink on its own 16% tint was 4.1:1; a shade darker is 5.7:1 */
:root[data-theme="light"] .conn-bar.quiet .conn-a{color:color-mix(in srgb,var(--acc-ink) 80%,#000)}
@supports not (color: color-mix(in srgb, red 50%, blue)){:root[data-theme="light"] .conn-bar.quiet .conn-a{color:var(--acc-ink)}}
/* its × (#454): beside the line, not inside its button, so hiding it never also connects */
.conn-bar.quiet .conn-row{display:flex;align-items:center;gap:2px}
.conn-x{flex:none;display:grid;place-items:center;width:26px;height:26px;border-radius:99px;color:var(--label-3);font-size:var(--fs-caption)}
.conn-x:active{background:var(--surface-2)}
:root[data-theme="light"] .conn-bar:not(.quiet) .conn-a{background:var(--surface)}
@supports not ((backdrop-filter:blur(1px)) or (-webkit-backdrop-filter:blur(1px))){
  .conn-bar{background:var(--bg)}
}
/* large title, the way a nav bar does it */
.hdr{display:flex;align-items:flex-end;justify-content:space-between;gap:12px;margin:8px 0 18px}
/* The title block gives way, the button on the right never does: a flex item will not shrink
   below its longest word, so "Упражнения" at 34px or "Hi Bartholomew_Jones" used to push the
   gear / "By muscle" past the screen edge. Two things follow from letting it shrink. Below 420px
   — every phone width we test — the title drops a step to 30px, because the 95 to 125px the
   Library button leaves the Polish and Russian titles is less than half of "Ćwiczenia" or
   "Упражнения" at 34px and they came apart into three lines; at 30px all 14 packs take two at
   most. And a word that still does not fit is broken with overflow-wrap:break-word, which moves
   the whole word to the next line first and breaks it only if it does not fit there either —
   `anywhere` broke "Bartholomew_Jones" mid-word even at 412px, where a line of its own was
   waiting for it. hyphens:auto goes with them: the hyphen costs a character's worth of width in
   a box this tight, and that is what turned "Упражнения" into "Упра / жнен / ия". */
.hdr>div{min-width:0}
.hdr>.btn{flex:none}
.hdr>.hdr-actions{display:flex;align-items:center;gap:8px;flex:none}
.hdr h1{font-size:var(--fs-large);line-height:var(--lh-tight);font-weight:700;letter-spacing:var(--ls-large);overflow-wrap:break-word}
/* the page title drops a step on phone widths (the Library's header leaves it the least room) */
@media (max-width:420px){:root{--fs-large:1.875rem}}
.hdr .sub{color:var(--label-2);font-size:var(--fs-subhead);letter-spacing:-.006em;margin-top:4px}
/* Library: the count line runs under the title row at full width instead of beside the "By muscle"
   button, which left it ~200px on a phone: the catalogue count plus your own exercises stays one
   line in every language. The ellipsis is only the safety net (the strings are kept short), and
   text-overflow follows the text direction, so Arabic clips on its own end. */
.hdr.lib-hdr{flex-wrap:wrap;align-items:center;row-gap:0}
.hdr.lib-hdr>.sub.lib-count{flex:1 0 100%;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
@media (max-width:360px){.hdr.lib-hdr>.sub.lib-count{white-space:normal;overflow:visible;text-overflow:clip}}
/* With the Community button (LIBRARY=on) three buttons share the row: at 360 px "By muscle" broke
   in two and Ladders ran off the screen (full QA 146). Each keeps one line, and the row wraps. */
.hdr.lib-hdr .lib-hdr-btns{flex-wrap:wrap;row-gap:6px;min-width:0}
.hdr.lib-hdr .lib-hdr-btns .btn{white-space:nowrap}

.iconbtn{
  width:36px;height:36px;border-radius:50%;flex:none;
  background:var(--surface);color:var(--label);
  display:flex;align-items:center;justify-content:center;font-size:1.125rem;
  transition:background var(--fast),transform var(--fast);
}
.iconbtn:active{transform:scale(var(--press-scale-sm))}
/* invisible hit-area extension: these look right at their size but fall short of a
   finger-sized target, so the pseudo element widens what the tap lands on without
   changing the painted box. Segmented buttons sit flush against each other, so they
   only grow vertically or the neighbour would steal the edge of the tap. */
.iconbtn,.chip,.seg button,.helpbtn{position:relative}
.iconbtn::before,.chip::before,.seg button::before,.helpbtn::before{content:'';position:absolute;inset:-6px}
.seg button::before{inset:-6px 0}
/* More of the same (tap-target probe, 1.4.5 UX round): the guest line's × was 26 px, the links
   under About 15 px tall, a small button 35, a switch 31. Each keeps its painted size and gets a
   target of about 44 px. Vertical only where a neighbour sits beside it. */
.conn-x,button.conn,.btn.sm,.sp-back,.sw,.bw-rate,.weekly-volume-toggle,.slevel-about,.sp-version a{position:relative}
.conn-x::before,button.conn::before,.btn.sm::before,.sp-back::before,.sw::before,.bw-rate::before,.weekly-volume-toggle::before,.slevel-about::before,.sp-version a::before{content:'';position:absolute;inset:-5px 0}
/* The ×: up and down by 9, and sideways out to the screen edge (the bar's own padding), not
   back over the line beside it: 9 px to the left took the right edge of its "Sign in" pill. */
.conn-x::before{inset:-9px;inset-inline:-2px calc(-1 * var(--pad))}
.sw::before{inset:-7px 0}
.bw-rate::before{inset:-6px 0}
.weekly-volume-toggle::before{inset:-11px 0}
.slevel-about::before,.sp-version a::before{inset:-14px -4px}
/* The About links sit on neighbouring lines, so their targets overlap. The words of every link
   lie above every target (views/Settings.jsx wraps them), so a tap on a link's words always
   opens that link, and only the gaps between the lines go to the nearer one. */
.sp-version{position:relative;z-index:0}
.sp-version a>span{position:relative;z-index:1}
.iconbtn.on-ss{background:var(--acc-soft);color:var(--acc-ink)}
.iconbtn:disabled{opacity:.32}

h4.sec{
  font-size:var(--fs-footnote);font-weight:400;letter-spacing:-.004em;color:var(--label-2);
  text-transform:none;margin:22px 0 8px;padding:0 4px;
}
.card h2{
  font-size:var(--fs-footnote);font-weight:400;letter-spacing:-.004em;color:var(--label-2);
  text-transform:none;margin:0 0 12px;
}
.row{display:flex;align-items:center;gap:12px}
.row.between{justify-content:space-between}
/* The body-weight card header (Home and Stats): title on the left, Goal + Log on the right. In
   German the title and the two buttons ("Ziel", "+ Eintragen") outgrow a 320px card by about
   55px, so the button pair may drop to a second line — still flush right, hence the auto margin. */
/* One card header for Home (components/CardHead.jsx, redesign 1.4.5 P2): icon, a small line, a
   17/600 title, an optional subtitle, at most one trailing control. */
.card-head{display:flex;align-items:center;gap:8px;min-width:0}
.card-head-main{display:flex;align-items:center;gap:10px;flex:1;min-width:0;text-align:start;color:inherit}
.card-head-toggle{padding:0;border:0;background:none;font:inherit;cursor:pointer}
.card-head-t{display:flex;flex-direction:column;gap:1px;flex:1;min-width:0}
.card-head-title{font-size:var(--fs-body);font-weight:600;line-height:1.25;letter-spacing:var(--ls-body);overflow-wrap:break-word;text-wrap:balance}
.card-head-sub{font-size:var(--fs-footnote);line-height:var(--lh-small);color:var(--label-2)}
.card-head-g{flex:none;display:grid;place-items:center;width:29px;height:29px;font-size:var(--fs-title2)}
.card-head>.iconbtn{flex:none;width:30px;height:30px;font-size:.875rem}
/* the card × owns its corner (card dismiss pass): 54 x 50 px, from the 8px gap before it to the
   card's padding edge, so a slightly-off tap still puts the card away (UUX touch-target-size) */
.card-head>.iconbtn::before{inset-block:-10px;inset-inline:-8px -16px}
.card-head>.chev{flex:none}
.card-head+*{margin-top:10px}
.card-head-indent{padding-inline-start:39px}
.card-head+.streak-meta-line{margin-top:2px}
.card-head+.ch-mini,.card-head+.streak-party{margin-top:8px}
.bw-head{flex-wrap:wrap;row-gap:8px}
.bw-head>.row{margin-inline-start:auto}
.bw-rate{display:flex;align-items:center;flex-wrap:wrap;gap:4px 8px;width:100%;margin-top:6px;padding:6px 2px;background:none;border:0;color:var(--label-2);font:inherit;font-size:var(--fs-subhead);line-height:1.3;text-align:start;cursor:pointer}
/* font:inherit above undid the .small on the button, so the trend line came out at the card's 17px
   and, on a 320px phone, broke into icon / two lines / a lone chevron (design review 1.4.5). */
/* one line of icon, words and chevron: the words wrap inside their own box, the chevron stays at the end */
.bw-rate{flex-wrap:nowrap}
.bw-rate-t{min-width:0}
.rate-range{display:grid;gap:8px;margin:14px 0 8px}

/* ----------------------------------------------------------------- card -- */
.card{
  background:var(--surface);border-radius:var(--r-card);
  padding:16px;margin-bottom:12px;
}
.card .big{font-size:1.875rem;font-weight:600;letter-spacing:-.026em;line-height:1.1}
/* A whole card that opens something (check-in, the streak's calendar, the advent card) answers the
   press the way a button does. A scale, not a fill: the seasonal cards bring their own ground. */
.card.tappable{transition:transform var(--fast) var(--ease)}
.card.tappable:active{transform:scale(var(--press-scale-card))}

/* Card dismiss pass (1.4.4): one pattern for a card or a row that opens something AND holds a
   control of its own (the recap's ×, the streak's weekly-sets line, Add to my plan, the quick add,
   Plan, a past workout's picture). The card is not a button. Its primary is a real <button>
   (.tap-main: CardHead's text, or a row's name) whose ::after stretches over the whole card, and the
   other controls are siblings layered above that cover. So:
   - a tap on or near the × lands on the × and nothing else, with no stopPropagation anywhere;
   - the card's press (the scale, or a row's fill) answers the primary only, never the ×;
   - a screen reader meets two plain buttons, one name each, never a button inside a button.
   (UUX touch-target-size / press-feedback / Semantic native controls; APPLE §10 hit padding;
   EMIL press feedback; WIG no nested interactive elements.) */
.tap-host{position:relative;isolation:isolate}
.tap-main{padding:0;margin:0;text-align:start;cursor:pointer;-webkit-tap-highlight-color:transparent}
.tap-main::after{content:'';position:absolute;inset:0;z-index:1;border-radius:var(--r-card)}
.tap-main:focus-visible{outline:none}
.tap-main:focus-visible::after{outline:2.5px solid var(--acc-ink);outline-offset:2px}
/* every other control in the card sits above the cover; position only where nothing set one */
:where(.tap-host) :where(button, a[href], input, select, textarea, [role="button"]):not(.tap-main){z-index:2}
:where(.tap-host button:not(.tap-main), .tap-host a[href], .tap-host [role="button"]){position:relative}
/* the routine editor's grip picks the row up with a mouse, so it stays reachable above the cover */
.tap-host [data-drag-handle]{position:relative;z-index:2}
.card.tap-host{transition:transform var(--fast) var(--ease)}
.card.tap-host:has(.tap-main:active){transform:scale(var(--press-scale-card))}
.item.tap-host:has(.tap-main:active),.wd-ex.tap-host:has(.tap-main:active){background:var(--press-fill)}
.wd-ex .tap-main::after{border-radius:10px}
.wd-ex .item-open{display:flex;flex-direction:column}
:where(.wd-ex .item-open)>span{display:block}

/* ------------------------------------------------------ inset group list -- */
.sect{margin-bottom:22px}
.sect-t{
  font-size:var(--fs-footnote);font-weight:400;color:var(--label-2);
  letter-spacing:-.004em;padding:0 4px 7px;display:block;
}
.sect-b{background:var(--surface);border-radius:var(--r-card);overflow:hidden}
.sect-f{font-size:var(--fs-footnote);color:var(--label-2);padding:7px 4px 0;line-height:1.38}
/* A full-width button straight above a grouped list (Programmes: "New programme", then "Starter
   programmes") kept 4px from the list's heading, which made the two read as one block. */
.btn+.sect{margin-top:22px}

.lrow{
  display:flex;align-items:center;gap:12px;width:100%;text-align: start;
  padding:11px 14px;min-height:46px;position:relative;color:var(--label);
  background:none;
}
/* hairline starts after the icon rail so the list reads as one object */
.lrow+.lrow::before{
  content:'';position:absolute;inset-inline-start:14px;inset-inline-end:0;top:0;height:var(--hair);background:var(--sep);
}
.lrow:has(.lrow-i)+.lrow:has(.lrow-i)::before{inset-inline-start:55px}
.lrow.tap:active{background:var(--press-fill)}
.lrow-i{
  width:29px;height:29px;border-radius:7px;flex:none;font-size:1.125rem;
  display:flex;align-items:center;justify-content:center;
  background:var(--tint,var(--acc));color:#fff;
}
/* A tile on the accent itself (no tint of its own, or the accent passed as one) takes the text
   colour made for the accent, and a green tile the one made for green: white on the brand's light
   green was 1.5:1. :where() keeps these as weak as .lrow-i, so a class that paints its own tile
   (.rec-i, .act-i, .rest) still wins. */
:root{--on-green:#fff}
.lrow-i:where(:not([style]),[style*="var(--acc)"]){color:var(--on-acc)}
.lrow-i:where([style*="var(--green)"]){color:var(--on-green)}
/* The title column never shrinks below its own longest word. With a basis of 0 and min-width:0 it
   only got what a capped value left over, and on a 320px phone "Progression" (96px) was painted over
   by "Linear progression" in a 37px box; min-width:auto — the flex default — is exactly the floor
   that case wants. A fixed 104px floor fixed that row and starved the rest: the backfill sheet's Date
   and Start-time rows have nothing but the title to give, so the floor shoved their fixed-width
   .timef off a 320px screen, and a short title like "Routine" (63px) took 104px away from the value
   beside it until "Freies Training" ellipsised. Asking only for the longest word takes nothing a row
   did not already owe the title. .lrow-t does not ellipsise on purpose — long settings titles wrap
   onto a second line — and the value next to it shrinks and ellipsises instead (below). */
.lrow-m{flex:1;min-width:auto;display:flex;flex-direction:column;gap:1px}
.lrow-t{font-size:var(--fs-body);letter-spacing:-.012em;line-height:1.25}
.lrow-s{font-size:var(--fs-footnote);color:var(--label-2);line-height:1.3}
/* Settings → Account ID: a machine string, so a machine face, small, and free to break anywhere
   rather than push the row past a phone's edge. */
.acct-id{font-family:ui-monospace,SFMono-Regular,Menlo,Consolas,monospace;font-size:var(--fs-caption);overflow-wrap:anywhere}
/* flex:none would let a long value ("Follow the routine (Linear progression)") run straight
   through the title next to it, since the title's column only holds out for its longest word.
   Letting the value shrink and ellipsise instead keeps the two out of each other's way.
   The cap is max-width, not flex-basis: .lrow-m is flex:1, so its basis is 0 and it absorbs
   none of the shrink — a long value would otherwise take the whole row and squeeze the title
   to 21px. A basis of 45% fixes that but reserves the space even for "3", costing the title
   141px on the rows that need it most. A cap does neither. */
.lrow-v{color:var(--label-2);font-size:var(--fs-body);letter-spacing:-.012em;flex:0 1 auto;max-width:55%;min-width:0;
  overflow:hidden;text-overflow:ellipsis;white-space:nowrap;text-align: end}
/* A row with a subtitle as well as a value (Settings → Workout → "Rest between warm-ups") is already
   two lines tall, so the value may take two lines too instead of holding 55% of the row on one: the
   title column was left its longest word and stacked "Rest / between / warm-ups" one word a line
   (design review 1.4.5). */
.lrow:has(.lrow-s)>.lrow-v{max-width:44%;white-space:normal;overflow:visible;text-overflow:clip;overflow-wrap:break-word;text-wrap:balance}
/* Still too tight on a phone when the value is words, not a number: in German "Wie die
   Arbeitssätze" beside "Pause vor der nächsten Übung" left the title a narrow column (QA 1.4.5).
   There the value moves under the subtitle, the way Settings' root rows show their preview
   (.sp-root-row below); Row adds .lrow-vlong only to rows with an icon, a subtitle and a long
   worded value. Wider screens keep it beside the title. */
@media (max-width:430px){
  .lrow.lrow-vlong{display:grid;grid-template-columns:auto minmax(0,1fr) auto;align-items:center;column-gap:12px;row-gap:3px}
  .lrow.lrow-vlong>.lrow-i{grid-column:1;grid-row:1 / span 2}
  .lrow.lrow-vlong>.lrow-m{grid-column:2;grid-row:1}
  .lrow.lrow-vlong>.lrow-v{grid-column:2;grid-row:2;max-width:none;text-align:start;font-size:var(--fs-subhead);color:var(--label)}
  .lrow.lrow-vlong>.lrow-c{grid-column:3;grid-row:1 / span 2}
}
.lrow-c{color:var(--label);font-size:var(--fs-subhead);flex:none;--icon-stroke:2.4}
.lrow-k{color:var(--acc-ink);font-size:var(--fs-body);flex:none;--icon-stroke:2.4}
.lrow.danger,.lrow.danger .lrow-t{color:var(--red)}
/* A routine slot's backup (#978): the name and plan open its own settings, the cross beside it
   removes it. Two buttons side by side, since a button may not hold another. */
.backup-row{padding-block:0;gap:4px}
.backup-open{display:flex;align-items:center;gap:12px;flex:1;min-width:0;min-height:46px;padding:11px 0;
  background:none;border:0;color:inherit;font:inherit;text-align:start;cursor:pointer}
.backup-open:active{opacity:.6}
.backup-open:focus-visible{outline:2px solid var(--acc);outline-offset:2px;border-radius:6px}
/* A warning under a settings row reads at subtitle size: a sentence, not a row title. */
.lrow.backup-lost .lrow-t{font-size:var(--fs-footnote);line-height:1.3;color:var(--label-2);letter-spacing:0}
/* The Stats exercise name gets its own line so long names cannot run into the title.
   Two columns only — label/value on the left, chevron on the right — so this is for rows
   WITHOUT an icon. `.lrow-i` is not placed here; on a row that has one it would auto-place
   into the grid and push the layout around. Give it a leading column before using this
   anywhere else. */
.lrow.lrow-stack-value{
  display:grid;grid-template-columns:minmax(0,1fr) auto;grid-template-rows:auto auto;
}
.lrow.lrow-stack-value .lrow-m{grid-column:1;grid-row:1}
.lrow.lrow-stack-value .lrow-v{grid-column:1;grid-row:2;width:100%;max-width:none;text-align:start}
.lrow.lrow-stack-value .lrow-c{grid-column:2;grid-row:1 / span 2;align-self:center}
/* an (i) before a row's control: painted small and dim so the control stays the loud thing,
   but with a finger-sized target like everything else — the padding is the hit area and the
   vertical negative margin keeps it from making the row taller. The horizontal ones pull the
   hit area back under the row's own 12px gap instead of adding to it. */
.helpbtn{
  color:var(--label-3);font-size:var(--fs-callout);background:none;line-height:0;flex:none;
  margin-block:-11px;margin-inline:-4px -2px;padding:11px 4px;
}
.helpbtn:active{color:var(--label)}

/* -------------------------------------------------------------- buttons -- */
.btn{
  display:inline-flex;align-items:center;justify-content:center;gap:7px;width:100%;
  padding:14px 18px;border-radius:var(--r);font-size:var(--fs-body);font-weight:600;
  letter-spacing:-.012em;background:var(--surface-2);color:var(--label);
  transition:transform var(--fast) var(--ease),background var(--fast),opacity var(--fast);
}
.btn .icn{font-size:1.1875rem}
.btn:active{transform:scale(var(--press-scale))}
.btn.primary{background:var(--acc);color:var(--on-acc)}
.btn.primary:active{background:var(--acc-2)}
.btn.tinted{background:var(--acc-soft);color:var(--acc-ink)}
.btn.danger{background:rgba(255,69,58,0.15);background:color-mix(in srgb,var(--red) 15%,transparent);color:var(--red)}
.btn.ghost,.btn.plain{background:none;color:var(--acc-ink);font-weight:400}
/* a ghost or plain button is a control: it scales like the others, no fill flash (P13) */
/* The quiet text button: Cancel and Done under a sheet's main button, "Lost access?" and "Continue
   without account" under sign-in, "Finish workout early". Every one of them is written ghost + dim,
   but .btn.ghost outranked .dim, so they all came out in the accent, as loud as the action above
   them. Secondary grey, not the tertiary .dim: these are still words to read (design review 1.4.5). */
.btn.ghost.dim,.btn.plain.dim{color:var(--label-2)}
.btn.ghost.dim{text-wrap:balance}   /* no lone last word: "Übungen" under "Training vorzeitig beenden" */
.btn.sm{padding:8px 14px;width:auto;font-size:var(--fs-subhead);border-radius:var(--r-sm);gap:5px}
.btn.sm .icn{font-size:var(--fs-callout)}
.btn.xs{padding:5px 10px;width:auto;font-size:var(--fs-footnote);border-radius:7px;gap:4px}
.btn:disabled{opacity:.32;pointer-events:none}
.weekly-volume-toggle{padding-block:0}
.weekly-volume-toggle .icn{transition:transform var(--fast) var(--ease)}
.weekly-volume-toggle[aria-expanded="true"] .icn{transform:rotate(180deg)}

/* ----------------------------------------------------------- tab bar ----- */
/* Nearly opaque, and deliberately so. At the old 72% the page read straight through the bar
   and the labels had to compete with whatever was scrolling behind them — nobody needs to read
   the content under a navigation bar. 94% keeps a hint of movement behind the glass without
   letting text through. The blur is also down from 24px to 10px: this is a fixed element, so
   the WebView recomposites the blurred region on every scroll frame, and on Android that is
   the single most expensive thing on the screen. See @supports below for the no-blur case. */
#tabbar{
  position:fixed;inset-inline-start:0;inset-inline-end:0;bottom:0;z-index:50;
  display:flex;justify-content:space-around;align-items:flex-end;
  padding:7px 6px calc(6px + var(--sab));
  background:var(--bg-el);background:color-mix(in srgb,var(--bg-el) 94%,transparent);
  -webkit-backdrop-filter:saturate(180%) blur(10px);backdrop-filter:saturate(180%) blur(10px);
  border-top:var(--hair) solid var(--sep-op);
}
:root[data-theme="light"] #tabbar{background:rgba(249,249,251,.94)}
/* 11px: the minimum text size Apple's HIG gives for iOS (11 pt) */
#tabbar button{
  flex:1;display:flex;flex-direction:column;align-items:center;gap:3px;
  color:var(--label-2);font-size:var(--fs-caption2);font-weight:500;letter-spacing:.005em;padding-top:3px;
  transition:color var(--fast);
}
/* The inactive tint is semi-transparent, so wherever two strokes cross inside an
   icon (the calendar's hangers over its frame, the divider's caps on its sides)
   the alpha doubled up and the icon read as a stack of loose layers. Carrying the
   fade on the <svg> instead of in the stroke colour flattens the icon first and
   fades it as one shape — and it does that for every icon, not just this one. */
#tabbar button .icn{font-size:1.5625rem;--icon-stroke:1.65;color:var(--label)}
#tabbar button.on{color:var(--acc-ink)}
#tabbar button.on .icn{--icon-stroke:2;color:inherit;opacity:1}
/* A connection problem while the banner is switched off (Settings → Show connection status):
   a dot on the Home tab and on the Settings gear. */
#tabbar .tab-ic{position:relative;display:inline-flex}
.tab-dot{
  position:absolute;top:-1px;right:-3px;width:8px;height:8px;border-radius:50%;
  background:var(--orange);box-shadow:0 0 0 2px var(--bg-el);pointer-events:none;
}
.iconbtn .tab-dot{top:5px;right:5px;box-shadow:0 0 0 2px var(--bg)}
#tabbar button.start{margin-top:-24px}
#tabbar button.start .cir{
  width:52px;height:52px;border-radius:50%;background:var(--acc);color:var(--on-acc);
  display:flex;align-items:center;justify-content:center;position:relative;
  box-shadow:0 6px 18px -4px var(--acc);box-shadow:0 6px 18px -4px color-mix(in srgb,var(--acc) 55%,transparent);
  transition:transform var(--fast) var(--ease);
}
#tabbar button.start:active .cir{transform:scale(.93)}
#tabbar button.start .cir .icn{font-size:1.625rem;--icon-stroke:2;color:inherit;opacity:1}
#tabbar button.start span{color:var(--acc-ink);font-weight:600}
#tabbar button.start .tab-time{font-variant-numeric:tabular-nums}
/* `.cir` is itself a <span>, so the label rules above and below reach it too and
   outrank the `.cir` block — which is how the running state ended up painting an
   orange play glyph onto an orange disc. Both states restate their own colour.
   The disc is orange in either theme, so its glyph is black, not `--on-acc`. */
#tabbar button.start .cir{color:var(--on-acc)}
#tabbar button.start.rec .cir{background:var(--orange);color:#000;box-shadow:0 6px 18px -4px var(--orange);box-shadow:0 6px 18px -4px color-mix(in srgb,var(--orange) 55%,transparent)}
#tabbar button.start.rec span{color:var(--orange-ink)}   /* the running clock is read: #ff9500 was 2.1:1 on the light bar */
#tabbar button.start.rec .cir::after{
  content:'';position:absolute;inset:0;border-radius:50%;
  border:2px solid var(--orange);animation:ping 1.9s var(--ease) infinite;
}
@keyframes ping{0%{transform:scale(1);opacity:.7}100%{transform:scale(1.45);opacity:0}}

/* NOTE on every backdrop-filter pair in this file: the -webkit- line comes first and the
   standard property last, which is the order a prefixed/standard pair wants — whichever is
   written last wins in the cascade, and that should be the standard name.

   Where backdrop-filter is genuinely unsupported there is no glass either — only the alpha,
   and the page shows through unblurred, which is the worst of both. Older Android WebViews
   never had it, and "reduce transparency" accessibility settings drop it. Those surfaces go
   fully opaque instead. Keep this in sync with the rules above. */
@supports not ((backdrop-filter:blur(1px)) or (-webkit-backdrop-filter:blur(1px))){
  #tabbar{background:var(--bg-el)}
  :root[data-theme="light"] #tabbar{background:#f9f9fb}
  #timer{background:var(--surface-raised)}
  #toast{background:var(--surface-2)}
}
/* The setting itself, read directly. The @supports fallback above only fires where backdrop-filter
   is missing; a browser that has it keeps the bars see-through even with Reduce Transparency on.
   Same opaque fills, on every translucent surface. */
@media (prefers-reduced-transparency: reduce){
  #tabbar,#timer,#toast,.conn-bar,.whdr.stick,.stats-index,.tr-bulk,.gl-sticky{-webkit-backdrop-filter:none;backdrop-filter:none}
  .pp-pill{-webkit-backdrop-filter:none;backdrop-filter:none;background:rgba(0,0,0,.78)}
  .tr-bulk{background:var(--bg-el)}
  #tabbar{background:var(--bg-el)}
  :root[data-theme="light"] #tabbar{background:#f9f9fb}
  #timer{background:var(--surface-raised)}
  #toast{background:var(--surface-2)}
  .conn-bar,.whdr.stick,.stats-index,.gl-sticky{background:var(--bg)}
  /* The badges over an animation and the dim behind a sheet: no frost, and the badge gets a
     darker pill so its white text no longer depends on what the picture shows behind it. */
  .exmedia .gifhint,.exmedia .giftoggle,.mback{-webkit-backdrop-filter:none;backdrop-filter:none}
  .exmedia .gifhint,.exmedia .giftoggle{background:rgba(0,0,0,.8)}
}

/* ------------------------------------------------------------ week strip -- */
.week{display:flex;justify-content:space-between;gap:4px}
.wday{
  flex:1;text-align:center;padding:8px 2px 9px;border-radius:10px;
  background:none;border:none;transition:background var(--fast);
}
/* The weekday initials in the readable grey and in their own case (Mo, Tu), as the Plan list writes
   them: the tiny tracked capitals in the faint grey were 2.6:1 (design review 1.4.5). */
.wday .lbl{font-size:var(--fs-caption);color:var(--label-2);font-weight:500;letter-spacing:0}
.wday .num{font-size:var(--fs-body);font-weight:400;margin:4px 0;letter-spacing:-.012em}
.wday .dot{width:5px;height:5px;border-radius:50%;background:transparent;margin:0 auto}
.wday .dot.plan{background:var(--label-3)}
.wday .dot.ovr{background:var(--orange)}
.wday .dot.done{background:var(--acc)}
/* a day off with a note on it (#261, lib/day-notes.js): the same colour on every calendar */
.wday .dot.noted{background:var(--indigo)}
.wday:active{background:var(--press-fill)}
.wday.today .num{
  background:var(--acc);color:var(--on-acc);font-weight:600;
  width:31px;height:31px;border-radius:50%;display:flex;align-items:center;
  justify-content:center;margin:2px auto;
}

/* ----------------------------------------------------------------- list -- */
.list{display:flex;flex-direction:column;gap:8px}
.item{
  display:flex;align-items:center;gap:12px;background:var(--surface);
  border-radius:var(--r-card);padding:10px 12px;min-height:60px;
  transition:background var(--fast);text-align: start;width:100%;
}
.item:not(.tap-host):active{background:var(--press-fill)}
.routine-list{position:relative}
/* The routine editor's rail (P4): the superset link beside Move up over Move down. Each button is
   40px wide; up and down reach into the row's padding, so each is a 40x40 target and the link a
   40px square, where they were 28x24 and 32x28 in three separate places. */
.re-rail{flex:none;display:grid;grid-template-columns:40px 40px;grid-template-rows:30px 30px;column-gap:4px;align-items:stretch;margin-block:-4px}
.re-rail .iconbtn{width:auto;height:auto;border-radius:9px;font-size:var(--fs-subhead);position:relative;background:var(--surface-2)}
.re-rail .re-link{grid-column:1;grid-row:1 / span 2;align-self:center;height:40px}
.re-rail .re-up{grid-column:2;grid-row:1;border-end-start-radius:4px;border-end-end-radius:4px}
.re-rail .re-down{grid-column:2;grid-row:2;margin-top:2px;border-start-start-radius:4px;border-start-end-radius:4px}
.re-rail .re-up::before{inset:-10px -2px 0}
.re-rail .re-down::before{inset:0 -2px -10px}
.re-rail .re-link::before{inset:-2px}
.re-rail span.re-link{display:block}
.re-rail .iconbtn.on-ss{background:var(--acc-soft);color:var(--acc-ink)}
/* the routine's actions (P4): a grouped list, then Delete apart, red, saying what it removes */
.re-acts{margin-top:14px}
.re-acts+.re-acts{margin-top:22px}
.re-act-i{flex:none;font-size:var(--fs-title3);color:var(--acc-ink)}
.re-danger .re-act-i{color:var(--red)}
.re-acts .lrow+.lrow::before{inset-inline-start:46px}
.lrow:disabled{opacity:.45;cursor:default}
/* the exercise sheet's Delete (P6): its own group at the end of the sheet */
.ex-del{margin-top:24px}
.ex-del+.ex-del{margin-top:16px}
.ex-del-i{flex:none;font-size:var(--fs-title3)}
.ex-merge-i{color:var(--acc-ink)}
.lrow:disabled:active{background:none}
/* One column at every width (#277), whatever page it is on. The desktop layout puts the #app
   lists outside a .narrow page in two columns, and before the .narrow rule below won on
   specificity this list sat in that grid on a computer, while the reorder measures its rows top
   to bottom and draws the drop line across the whole list: an exercise dragged just below the
   next one in its column landed at the end. Supersets ("the exercise above") read as a column too. */
#app .list.routine-list{display:flex;flex-direction:column}
.routine-drag-row{touch-action:pan-y;-webkit-touch-callout:none;position:relative;transition:transform var(--fast) var(--ease)}
.routine-list.is-reordering{user-select:none;-webkit-user-select:none}
.routine-list.is-reordering .routine-drag-row{transition:none}
.routine-drag-row.is-dragging{z-index:2;pointer-events:none}
.routine-drag-row.is-dragging .item{box-shadow:0 10px 28px rgba(0,0,0,.22);background:var(--surface-2)}
.routine-drop-indicator{
  position:absolute;left:6px;right:6px;height:3px;border-radius:99px;
  background:var(--acc);transform:translateY(-50%);pointer-events:none;z-index:3;
}
/* The drag handle (#277, #114). A long press anywhere on a row reorders it on every device,
   but nothing on screen said so, and with a mouse nobody holds a row to find out. So a pointer
   device gets the grip it looks for, with a grab cursor, and pressing it picks the row up at
   once (RoutineEdit.jsx). A touch screen keeps the long press and the row's full width. */
.routine-grip{
  display:none;flex:none;align-self:stretch;align-items:center;margin:-10px -6px -10px -4px;padding:0 4px;
  color:var(--label-3);font-size:var(--fs-callout);cursor:grab;touch-action:none;user-select:none;-webkit-user-select:none;
}
@media (hover:hover) and (pointer:fine){
  .routine-grip{display:flex}
  .routine-grip:hover{color:var(--label-2)}
}
.routine-list.is-reordering,.routine-list.is-reordering *{cursor:grabbing}
.thumb{width:50px;height:50px;border-radius:9px;object-fit:cover;background:#fff;flex:none}
/* exercise pictures are decoration inside tappable rows/cards: no save-image callout on
   a long press and no drag ghost when a scroll starts on the picture */
.thumb,.exmedia img,.exmedia video{-webkit-touch-callout:none;-webkit-user-drag:none;user-select:none;-webkit-user-select:none}
.thumb-x{
  display:flex;align-items:center;justify-content:center;font-size:1.3125rem;
  background:var(--surface-2);color:var(--label-2);
}
.item .tt{font-size:var(--fs-callout);font-weight:400;line-height:1.25;letter-spacing:-.009em}
/* A row's subtitle wherever it sits: outside an .item it had no rule and came out as a second
   17px title (Home's rest day, a past workout's sets, the exercise history). */
.ss{color:var(--label-2);font-size:var(--fs-footnote);margin-top:2px}
.item .ss{color:var(--label-2);font-size:var(--fs-footnote);margin-top:2px}
.item .grow{flex:1;min-width:0}
/* A row's opener as a real button (the routine editor's exercise name), so a row holding other
   buttons is no button itself. Reads as the plain text it replaced. */
.item .item-open{display:flex;flex-direction:column;justify-content:center;align-self:stretch;text-align:start}
.item .item-open>span{display:block}
.chev{color:var(--label);flex:none;font-size:var(--fs-subhead);--icon-stroke:2.4}
.tag{
  display:inline-flex;align-items:center;gap:3px;background:var(--surface-2);
  color:var(--label-2);border-radius:6px;padding:3px 7px;font-size:var(--fs-caption);
  font-weight:500;text-transform:capitalize;
}
.tag.acc{background:var(--acc-soft);color:var(--acc-ink)}
/* Left / Right on a per-side row: one width for both (#322). The two hidden words share the
   visible one's grid cell, so the pill is as wide as the longer word. */
.tag.sidepill{display:inline-grid;justify-items:center;flex:none}
.tag.sidepill>span,.tag.sidepill::before,.tag.sidepill::after{grid-area:1/1}
.tag.sidepill::before{content:attr(data-l);visibility:hidden}
.tag.sidepill::after{content:attr(data-r);visibility:hidden}
/* favourite marker (issue #6): a small yellow star glued to the exercise name — distinct from
   the accent "chosen" tag at the row's end, which means "already in a routine or the log" */
.fav-star{color:var(--gold-ink);font-size:var(--fs-caption);display:inline-block;margin-inline-end:5px;vertical-align:-1px}
.fav-btn{margin-top:-4px;flex:none}
/* One long word (a German custom name) wraps instead of pushing the star off the screen. */
.exdetail-name{min-width:0;overflow-wrap:anywhere}
.fav-btn.on{color:var(--gold-ink)}
/* Exercise cards (S.exerciseView 'cards', ExerciseViewToggle): the Library, the picker and the
   muscle explorer as a grid of pictures with the name underneath — two across on a phone, more
   as the page or sheet widens. The id-prefixed selectors outrank the desktop rules further down
   that make every #app list two columns and every sheet list one. The catalogue pictures are
   180px, which is why a card stays near that size instead of filling a phone's width. */
.list.ex-grid,#app .list.ex-grid,#modal-root .list.ex-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(150px,1fr));gap:10px}
.ex-grid .item{position:relative;flex-direction:column;align-items:stretch;gap:8px;padding:8px}
.ex-grid .item .thumb{width:100%;height:auto;aspect-ratio:1;border-radius:12px}
.ex-grid .item .thumb-x{font-size:2.25rem}
.ex-grid .item .tt{font-size:var(--fs-subhead)}
/* The badges ride on the picture's top corners and "+ Plan" spans the foot of the card. The
   picker's "+" carries an inline padding/margin that widens its hit area in a row; on a card it
   sits on the picture, so those give way here. */
.ex-grid .item>.tag{position:absolute;top:14px;inset-inline-start:14px}
.ex-grid .item:not(.ex-new)>.chev{position:absolute;top:14px;inset-inline-end:14px;width:32px;height:32px;margin:0 !important;padding:7px !important;border-radius:50%;background:var(--surface)}
.ex-grid .item>.btn{width:100%}
/* "Create your own exercise" stays a row across the top of the grid */
.ex-grid .item.ex-new{grid-column:1/-1;flex-direction:row;align-items:center;gap:12px;padding:10px 12px}
.ex-grid .item.ex-new .thumb{width:50px;height:50px;border-radius:9px}
.ex-grid .item.ex-new .thumb-x{font-size:1.3125rem}
/* The list/cards button (ExerciseViewToggle) at the end of the search field, as tall as it and
   dressed like it; pressed while the cards are on. */
.search-row{display:flex;gap:8px}
.search-row>.search{flex:1;min-width:0}
.search-row>.ex-view-btn{width:46px;height:auto;border-radius:10px;background:var(--surface-2);font-size:var(--fs-title3)}
:root[data-theme="light"] .search-row>.ex-view-btn{background:rgba(118,118,128,.12)}
.search-row>.ex-view-btn.on,:root[data-theme="light"] .search-row>.ex-view-btn.on{background:var(--acc-soft);color:var(--acc-ink)}

/* ---------------------------------------------------------------- chips -- */
.chips{
  display:flex;gap:7px;overflow-x:auto;padding:4px 4px 6px;   /* room for a chip's focus outline inside a sheet (#162) */
  scrollbar-width:none;
}
.chips::-webkit-scrollbar{display:none}
/* horizontal strips: keep a sideways overscroll from chaining to the page and leave a
   margin when a chip is scrolled into view. */
.chips,.hm-wrap{overscroll-behavior-x:contain;scroll-padding-inline:16px}
/* EVERY sideways strip in the app, in one place (src/strips.test.js fails a new overflow-x:auto
   rule that is not listed here). overflow-x:auto quietly makes overflow-y auto as well, so a
   strip whose children poke out a few pixels (a chip's 44 pt hit area, a focus ring) became a
   vertical scroller too: on iOS a vertical swipe on it dragged the strip down with the finger
   instead of scrolling the page (Settings > Live widget's moments, 1.4.5 TestFlight 67; the chip
   rows before that). So a strip never scrolls vertically (overflow-y:hidden), keeps its sideways
   overscroll to itself, and leaves both pan axes to the browser: a sideways swipe scrolls the
   strip, a vertical one that starts on it scrolls the page (pan-x alone used to swallow that). */
.chips,.seg.seg-scroll,.fv-strip,.pc-picks,.sharew-pick,.ci-rail,.tr-controls .tr-chips,.hm-wrap,.pcard-tabs,.chips-row{
  overflow-y:hidden;overscroll-behavior-x:contain;overscroll-behavior-y:auto;touch-action:pan-x pan-y}
:is(.chips,.seg.seg-scroll,.fv-strip,.pc-picks,.sharew-pick,.ci-rail,.tr-chips,.pcard-tabs,.chips-row) :is(.chip,button)::before{top:0;bottom:0}
/* The chip hit-area (.chip::before, inset:-6px) must not poke out of the strip vertically:
   overflow-x:auto makes overflow-y auto as well, and that 6px of positioned overflow gave
   the 32px row a 36px scroll height — a diagonal swipe, wheel or drag then scrolled the
   whole row up by 4px and left it there. Vertical slop is clipped by the strip anyway. */
.chips .chip::before{top:0;bottom:0}
/* A row of a few chips that never scrolls (the weigh-in nudges): no strip to poke out of, so each
   chip gets the full 44 pt tap height, and they wrap rather than run off a narrow screen. */
.chips.fit{overflow:visible;flex-wrap:wrap}
.chips.fit .chip::before{top:-7px;bottom:-7px}
.chip{
  flex:none;padding:6px 13px;border-radius:99px;background:var(--surface);
  font-size:.875rem;font-weight:400;color:var(--label);text-transform:capitalize;
  letter-spacing:-.006em;transition:background var(--fast),color var(--fast),transform var(--fast) var(--ease);
}
.chip:active{transform:scale(var(--press-scale))}
.chip.on{background:var(--acc);color:var(--on-acc);font-weight:500}
.chip.on .dim{color:color-mix(in srgb,var(--on-acc) 62%,transparent)}
@supports not (color: color-mix(in srgb, red 50%, blue)){.chip.on .dim{color:var(--on-acc)}}
/* A chip with an icon in front (the day note's Sick / Travelling / …): the icon is a block, so
   without this the label wrapped under it and every chip became a two-line button. One line
   each; a row wider than the sheet scrolls sideways like every .chips strip. */
.chip.ichip{display:inline-flex;align-items:center;gap:6px;white-space:nowrap}
/* The Library's one filter row (P7): a chosen chip is a neutral fill, --label on --surface-3, so
   the accent is not spent on chrome three times before the first exercise. */
.lib-filters{margin-bottom:10px}
.lib-filters .chip.on{background:var(--surface-3);color:var(--label)}
.lib-filters .chip.ichip .icn{font-size:var(--fs-caption);--icon-stroke:2.2}
.lib-filters .chip.on .icn{color:var(--label-2)}
.lib-fbtn .icn{font-size:var(--fs-subhead)!important;--icon-stroke:1.9!important}
.lib-fn{min-width:18px;height:18px;padding:0 5px;border-radius:9px;background:var(--label);color:var(--bg);font-size:var(--fs-caption);font-weight:600;display:inline-grid;place-items:center;font-variant-numeric:tabular-nums}
.chips.wrap{flex-wrap:wrap;overflow:visible;touch-action:auto}
.lib-fsheet .chip.on{background:var(--surface-3);color:var(--label)}
/* the row's "add to my plan": a quiet trailing icon button instead of a tinted "+ Plan" on every row */
.item .lib-add{width:32px;height:32px;font-size:var(--fs-subhead);background:var(--surface-2);color:var(--label-2)}
.chip .qstate{text-transform:none}
/* On a phone these rows scroll by swipe. On a pointer device lib/hchips.js lets you
   click-drag anywhere on the row to pull it along; a grab cursor on rows that actually
   overflow (data-xscroll, set by hchips.js on hover) is the hint. */
@media (hover:hover) and (pointer:fine){
  .chips[data-xscroll]{cursor:grab}
}
/* while a drag is in flight: no text selection, grabbing cursor everywhere (the `*` rule
   outweighs button{cursor:pointer} so it holds even over a chip) */
body.chips-dragging{cursor:grabbing;user-select:none;-webkit-user-select:none}
body.chips-dragging *{cursor:inherit}

/* =========================== CONTROLS ==================================== */

/* --- text field --- */
.field,.input{
  width:100%;background:var(--surface);border:none;border-radius:var(--r);
  padding:13px 15px;font-size:var(--fs-body);letter-spacing:-.012em;outline:none;
  transition:box-shadow var(--fast);
}
.field::placeholder,.input::placeholder{color:var(--label-3)}
/* The two search boxes sit on a grey fill, where --label-3 is 2.6:1 (dark) and 1.7:1 (light); a placeholder is text */
.search .input::placeholder,.searchf .field::placeholder{color:var(--label-2)}
:root[data-theme="light"] .search .input::placeholder,:root[data-theme="light"] .searchf .field::placeholder{color:rgba(60,60,67,.8)}
.field:focus,.input:focus{box-shadow:inset 0 0 0 2px var(--acc)}
.field.area,textarea.input{min-height:92px;resize:vertical;line-height:1.42}
.measure-date{display:block;margin-bottom:14px}
.measure-date>span,.measure-field>span:first-child{display:block;color:var(--label-2);font-size:var(--fs-footnote);margin:0 2px 6px}
.measure-date .field{background:var(--surface-2)}
/* The weigh-in sheet's date and time side by side (#859); the list's rows open a weigh-in to edit. */
.bw-when{gap:10px;align-items:stretch;margin-bottom:14px}
.bw-when>.measure-date{flex:1;min-width:0;margin-bottom:0}
.bw-when>.bw-time{flex:0 0 auto;display:flex;flex-direction:column}
.bw-time .timef{display:flex;flex:1;min-height:44px;width:100%;box-sizing:border-box;background:var(--surface-2)}
.bw-row{padding:9px 2px;border-bottom:1px solid var(--sep)}
.bw-row.bw-sub{padding-inline-start:14px}
.bw-when-btn{background:none;border:0;padding:4px 0;font:inherit;color:inherit;text-align:start;cursor:pointer;display:inline-flex;align-items:center;gap:6px;min-width:0}
.bw-src{font-size:var(--fs-caption2);color:var(--pink)}
.bw-day{padding:10px 2px 2px}
.measure-form{display:grid;grid-template-columns:1fr 1fr;gap:11px 10px}
.measure-field{min-width:0}
.measure-input{height:47px;background:var(--surface-2);border-radius:var(--r);display:flex;align-items:center;padding:0 12px;gap:6px}
.measure-input .num{width:100%;min-width:0;background:transparent;border:0;outline:none;font-size:1.125rem;font-weight:500;color:var(--label);padding:0}
.measure-input i{font-style:normal;color:var(--label-3);font-size:var(--fs-footnote)}
.measure-options{margin:12px 0 16px}
.measure-select{margin-bottom:10px;background:var(--surface-2)}
.measure-preview{display:flex;flex-wrap:wrap;gap:6px 12px;margin-top:11px;padding-top:10px;border-top:1px solid var(--sep);font-size:var(--fs-caption);color:var(--label-2)}
.measure-preview b{color:var(--label);font-weight:500}
/* Body composition from the health hub (components/HealthBodyCard.jsx): two tiles a row. */
.hc-body{margin-top:12px}
.hc-body-grid{display:grid;grid-template-columns:1fr 1fr;gap:12px 10px;margin-top:10px}
.hc-body-cell{min-width:0;display:flex;flex-direction:column;gap:2px}
.hc-body-k{font-size:var(--fs-caption);color:var(--label-2);overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.hc-body-cell b{font-size:var(--fs-title3);font-weight:600;font-variant-numeric:tabular-nums;color:var(--label)}
.hc-body-cell b i{font-style:normal;font-weight:400;font-size:var(--fs-footnote);color:var(--label-3)}
.hc-body-s{font-size:var(--fs-caption);color:var(--label-3)}
/* Daily form (v1.4.5, gm-insights): the check-in sheet before a workout (components/DailyCheckin.jsx)
   and the card in Stats (components/DailyFormCard.jsx). The scale is five equal pips in a tone-step
   track; the chosen one takes the accent. No borders, the surfaces step in tone. */
.dfc-sub{margin:-2px 0 14px;line-height:1.45}
.dfc-row{margin-bottom:12px}
.dfc-q{display:flex;align-items:center;gap:8px;font-size:var(--fs-subhead);font-weight:600;color:var(--label);margin-bottom:6px}
.dfc-q .ico,.dfc-q svg{width:18px;height:18px;color:var(--label-2)}
.dfc-scale{display:grid;grid-template-columns:repeat(5,1fr);gap:4px;background:var(--surface-2);border-radius:12px;padding:3px}
.dfc-pip{min-height:44px;border:0;border-radius:9px;background:transparent;color:var(--label-2);font:inherit;font-size:var(--fs-body);font-weight:600;font-variant-numeric:tabular-nums;cursor:pointer;
  transition:background-color var(--fast,160ms) var(--ease,ease-out),color var(--fast,160ms) var(--ease,ease-out),transform 120ms ease-out;touch-action:manipulation}
.dfc-pip:active{transform:scale(.95)}
.dfc-pip.on{background:var(--acc);color:var(--on-acc)}
.dfc-pip:focus-visible{outline:2px solid var(--acc);outline-offset:2px}
.dfc-ends{display:flex;justify-content:space-between;gap:12px;margin-top:4px;font-size:var(--fs-caption);color:var(--label-2)}
.dfc-ends span:last-child{text-align:end}
.dfc-hint{margin:-6px 0 12px}
.dfc-light{background:var(--surface-2);border-radius:var(--r);padding:12px 14px;margin:4px 0 14px;display:flex;flex-direction:column;gap:8px}
.dfc-light .seg-inline{margin-inline-start:0;width:100%}
.dfc-light-t{font-weight:600;color:var(--label)}
.dform-card .dfc-vitals{display:grid;grid-template-columns:1fr 1fr;gap:12px 10px;margin-top:12px}
.dfc-vital{min-width:0;display:flex;flex-direction:column;gap:2px}
.dfc-vital-k{font-size:var(--fs-caption);color:var(--label-2);overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.dfc-vital b{font-size:var(--fs-title3);font-weight:600;font-variant-numeric:tabular-nums;color:var(--label)}
.dfc-vital b i{font-style:normal;font-weight:400;font-size:var(--fs-footnote);color:var(--label-2)}
.dfc-vital-s{font-size:var(--fs-caption);color:var(--label-2)}
.dfc-src{margin-top:8px}
.dfc-ins{display:flex;flex-direction:column;margin-top:12px;background:var(--surface-2);border-radius:var(--r);overflow:hidden}
.dfc-in{display:flex;align-items:center;gap:12px;padding:11px 14px}
.dfc-in+.dfc-in{box-shadow:inset 0 .5px 0 var(--sep)}
.dfc-in-m{flex:1;min-width:0;display:flex;flex-direction:column;gap:2px}
.dfc-in-t{font-size:var(--fs-subhead);color:var(--label);font-weight:500}
.dfc-in-s{font-size:var(--fs-caption);color:var(--label-2)}
.dfc-in-v{flex:none;font-size:var(--fs-title3);font-weight:600;font-variant-numeric:tabular-nums;color:var(--label)}
.dfc-in-v.up{color:var(--green-ink)}
.dfc-note{margin-top:10px;line-height:1.45}
@media (prefers-reduced-motion:reduce){.dfc-pip{transition:background-color 120ms ease,color 120ms ease}.dfc-pip:active{transform:none}}
.exnote{
  background:var(--surface);border-radius:var(--r);padding:13px 15px;
  line-height:1.45;white-space:pre-wrap;font-size:var(--fs-subhead);margin-bottom:10px;color:var(--label-2);
}

/* --- search field --- */
.searchf{position:relative;display:flex;align-items:center}
.searchf .lead{
  position:absolute;inset-inline-start:11px;font-size:var(--fs-callout);color:var(--label-3);
  pointer-events:none;--icon-stroke:2.1;z-index:1;
}
.searchf .field{padding-inline-start:35px;padding-inline-end:36px;background:var(--surface-2);border-radius:10px}
:root[data-theme="light"] .searchf .field{background:rgba(118,118,128,.12)}
.searchf .clear{
  position:absolute;inset-inline-end:8px;width:22px;height:22px;border-radius:50%;
  background:var(--label-3);color:var(--bg);display:flex;align-items:center;
  justify-content:center;font-size:var(--fs-caption2);--icon-stroke:3;
}
/* legacy .search wrapper */
.search{position:relative}
.search .input{padding-inline-start:35px;background:var(--surface-2);border-radius:10px}
:root[data-theme="light"] .search .input{background:rgba(118,118,128,.12)}
.search>svg{
  position:absolute;inset-inline-start:11px;top:50%;transform:translateY(-50%);z-index:1;
  width:16px;height:16px;stroke:var(--label-3);fill:none;stroke-width:2.1;stroke-linecap:round;
}
/* The live result count (Library and the exercise picker, from GitLab !31): a pill at the end
   of the field while a search or filter narrows the list. The field makes room for it only while
   it is there, so a long placeholder is not cut short for nothing. */
.search.has-count .input{padding-inline-end:62px}
.search .search-count{
  position:absolute;inset-inline-end:9px;top:50%;transform:translateY(-50%);
  font-size:var(--fs-caption);font-weight:600;line-height:1.4;color:var(--label-2);
  background:var(--surface-3);padding:2px 8px;border-radius:99px;
  font-variant-numeric:tabular-nums;pointer-events:none;user-select:none;
}
/* The × that empties the search (Library and the exercise picker), the same round button as
   SearchField's, at the end of the field; the count moves in beside it while both show. */
.search .clear{
  position:absolute;inset-inline-end:8px;top:50%;transform:translateY(-50%);z-index:1;
  width:22px;height:22px;border-radius:50%;
  background:var(--label-3);color:var(--bg);display:flex;align-items:center;
  justify-content:center;font-size:var(--fs-caption2);--icon-stroke:3;
}
.search.has-clear .input{padding-inline-end:36px}
.search.has-count.has-clear .input{padding-inline-end:90px}
.search.has-clear .search-count{inset-inline-end:36px}

/* --- switch --- */
.sw{
  width:51px;height:31px;border-radius:99px;background:var(--surface-3);
  flex:none;padding:2px;display:flex;align-items:center;
  transition:background var(--med) var(--ease);
}
.sw .knob{
  width:27px;height:27px;border-radius:50%;background:#fff;
  box-shadow:0 3px 8px rgba(0,0,0,.15),0 1px 1px rgba(0,0,0,.16);
  transition:transform var(--med) var(--ease),width var(--fast) var(--ease);
}
.sw.on{background:var(--acc)}
/* On an accent nearly as light as the knob (an own white or pale yellow, the gold preset) the
   knob gets a hairline ring so it does not vanish into the track. lib/accent.js sets --knob-ring
   for an own colour; it is transparent everywhere else. */
.sw.on .knob{box-shadow:0 0 0 1px var(--knob-ring,transparent),0 3px 8px rgba(0,0,0,.15),0 1px 1px rgba(0,0,0,.16)}
.sw.on .knob{transform:translateX(20px)}
.sw:active .knob{width:31px}
.sw.on:active .knob{transform:translateX(16px)}
.sw:disabled{opacity:.4}

/* --- segmented control --- */
/* flex, not grid: an absolutely-positioned child of a GRID container is placed
   into a grid area, so the sliding thumb resolved top/bottom against the wrong
   box and overflowed the track. A flex container leaves abspos children on the
   padding box, which is what the thumb needs. */
.seg{
  position:relative;display:flex;
  background:var(--surface-3);border-radius:9px;padding:2px;isolation:isolate;
}
.seg>button{flex:1 1 0;min-width:0}
:root[data-theme="light"] .seg{background:rgba(118,118,128,.12)}
.seg-sel{
  position:absolute;z-index:0;top:2px;bottom:2px;inset-inline-start:2px;
  width:calc((100% - 4px)/var(--n));
  transform:translateX(calc(100% * var(--i)));
  background:var(--surface);border-radius:7px;
  box-shadow:0 3px 8px rgba(0,0,0,.12),0 1px 1px rgba(0,0,0,.06);
  transition:transform var(--med) var(--ease);
}
:root[data-theme="light"] .seg-sel{background:#fff}
/* Dark: the chosen segment is raised, a step lighter than its track, as on the iPhone. It used to
   be --surface on a --surface-3 track, darker than the track, so the choice read as a dent pressed
   into the control rather than the piece standing on it (design review 1.4.5). */
:root:not([data-theme="light"]) .seg{background:rgba(118,118,128,.24)}
:root:not([data-theme="light"]) .seg-sel{background:#636366;box-shadow:0 3px 8px rgba(0,0,0,.24),0 1px 1px rgba(0,0,0,.12)}
.seg button{
  position:relative;z-index:1;padding:6px 8px;font-size:.875rem;font-weight:500;
  letter-spacing:-.006em;color:var(--label);display:flex;align-items:center;
  justify-content:center;gap:5px;min-height:32px;transition:opacity var(--fast),transform var(--fast) var(--ease);
}
.seg button .icn{font-size:var(--fs-callout)}
.seg button:not(.on){color:var(--label-2);font-weight:400}
.seg button:active{transform:scale(var(--press-scale))}
/* sitting in a list row: shrink to content instead of filling the row. The control never
   shrinks below its labels, so a row whose title and control do not both fit — most translated
   packs at 390px: "Übungs-Animationen" against "Voll · Klein · Aus" — wraps the control onto its
   own line under the title instead of painting it over the title. */
.seg-inline{flex:none;min-width:132px;max-width:100%;margin-inline-start:auto}
.lrow:has(.seg-inline){flex-wrap:wrap}
.lrow:has(.seg-inline) .lrow-m{min-width:min(150px,100%)}
.seg-range{margin-bottom:10px}
/* More choices than a phone row holds (Stats → Exercise progress can offer five): each segment as
   wide as its label, the row scrolling sideways inside its track, the chosen one lifted in place.
   Squeezed into fifths, "Top set" broke onto two lines and "Bodyweight" ran out of the track.
   Where the row does fit, the segments still share it out evenly (design review 1.4.5). */
.seg.seg-scroll{overflow-x:auto;scrollbar-width:none}
.seg.seg-scroll::-webkit-scrollbar{display:none}
.seg.seg-scroll>button{flex:1 0 auto;padding-inline:12px;white-space:nowrap;border-radius:7px;transition:background var(--fast),opacity var(--fast)}
.seg.seg-scroll>.seg-sel{display:none}
.seg.seg-scroll>button.on{background:var(--surface);box-shadow:0 3px 8px rgba(0,0,0,.12),0 1px 1px rgba(0,0,0,.06)}
:root[data-theme="light"] .seg.seg-scroll>button.on{background:#fff}
:root:not([data-theme="light"]) .seg.seg-scroll>button.on{background:#636366}
/* Every segment as wide as the widest label (QA 10-05: with flex:1 1 0 the track was sized by the
   labels' sum but split evenly, so "Compact" / "Versteckt" got less than its own width and
   touched the segment's edge). A grid of equal 1fr columns sizes each to the widest one, so the
   thumb (100%/n) still lines up; the sliding thumb is absolutely positioned with no grid
   placement, so its box is the track's padding box, as in the flex version. */
.seg-inline{display:grid;grid-auto-flow:column;grid-auto-columns:1fr}
.seg-inline button{padding:5px 12px;font-size:var(--fs-footnote);min-height:28px}
.seg-inline button span{white-space:nowrap}
.seg-inline button .icn{font-size:.875rem}

/* native time input, restyled to sit in a row like a value label */
.timef{
  background:var(--surface-2);border:none;border-radius:8px;padding:6px 10px;
  font-size:var(--fs-callout);color:var(--label);outline:none;font-variant-numeric:tabular-nums;
  min-width:0;max-width:100%;
}
/* A date or time field is as wide as the browser draws it and will not give way, and neither will
   the title beside it once that is down to its longest word: the Polish "Godzina rozpoczęcia" plus
   the clock leaves a 320px row 17px short, and the field then hangs over the edge of the card with
   its picker icon. Such a row wraps the field onto a line of its own under the title instead, still
   flush right — the same way a row carrying an inline segmented control does. */
.lrow:has(.timef){flex-wrap:wrap}
.lrow>.timef{margin-inline-start:auto}
.timef::-webkit-calendar-picker-indicator{filter:invert(.5)}
:root[data-theme="light"] .timef::-webkit-calendar-picker-indicator{filter:none}

/* --- stepper --- */
.stp-w{display:flex;flex-direction:column;gap:6px;min-width:0}
.stp-l{font-size:var(--fs-footnote);color:var(--label-2);text-align:center}
.stp{
  display:flex;align-items:center;background:var(--surface-2);
  border-radius:10px;overflow:hidden;min-width:0;
}
.stp button{
  width:40px;height:44px;flex:none;color:var(--label);font-size:var(--fs-callout);
  display:flex;align-items:center;justify-content:center;
  transition:background var(--fast),transform var(--fast) var(--ease);--icon-stroke:2.2;
}
.stp button:active{transform:scale(var(--press-scale-sm))}
.stp button:focus-visible{outline-offset:-2px}   /* .stp clips, so an outside ring was cut off */
.stp .val{
  flex:1;min-width:0;display:flex;align-items:baseline;justify-content:center;gap:3px;padding:0 2px;
  align-self:stretch;
}
.stp .num:focus-visible{outline:2px solid var(--acc-ink);outline-offset:-2px;border-radius:8px}
.stp .val i{font-style:normal;font-size:var(--fs-caption);color:var(--label-2);flex:none}
.stp .num{
  width:100%;min-width:0;text-align:center;background:none;border:none;outline:none;
  font-size:var(--fs-body);font-weight:500;letter-spacing:-.012em;padding:0;
  -moz-appearance:textfield;appearance:textfield;
  /* the field is the whole height of the stepper, not just its 18px text line, so a tap
     anywhere between the two buttons focuses it */
  height:100%;min-height:40px;cursor:text;
}
.stp .num::-webkit-inner-spin-button{display:none}
.stp.invalid{box-shadow:inset 0 0 0 1px var(--red)}

/* --- slider --- */
.sld{position:relative;height:32px;display:flex;align-items:center;cursor:pointer;touch-action:none}
.sld-track{
  position:absolute;inset-inline-start:0;inset-inline-end:0;height:6px;border-radius:99px;
  background:var(--surface-3);overflow:hidden;
}
.sld-fill{display:block;height:100%;background:var(--acc);border-radius:99px}
.sld-knob{
  position:absolute;width:26px;height:26px;border-radius:50%;background:#fff;
  transform:translateX(-50%);
  box-shadow:0 4px 10px rgba(0,0,0,.22),0 1px 2px rgba(0,0,0,.16);
  transition:transform var(--fast) var(--ease);
}
.sld.dragging .sld-knob{transform:translateX(-50%) scale(1.14)}

/* --- checkbox --- */
.chk,.ck{
  width:30px;height:30px;border-radius:50%;flex:none;position:relative;
  display:flex;align-items:center;justify-content:center;
  /* The ring is the screen's main control, so it gets the 3:1 a control needs: --label-4 was 1.5:1
     and vanished in a bright gym (design review 1.4.5). */
  background:none;box-shadow:inset 0 0 0 1.8px var(--grey);color:transparent;
  transition:background var(--fast),box-shadow var(--fast),color var(--fast),transform var(--fast);
}
.chk .icn{font-size:var(--fs-callout);--icon-stroke:2.6}
/* 30px is the right look next to a stepper but a poor target: extend the tap area to 44px
   without painting it; the left side stays shorter so a neighbouring button keeps its edge
   (set rows have an 8px gap, so they take the full 7px) */
.chk::before,.ck::before{content:'';position:absolute;inset:-7px -7px -7px -4px}
.setrow .chk::before{inset:-7px}
.chk.on{background:var(--acc);box-shadow:none;color:var(--on-acc)}
.chk:active,.ck:active{transform:scale(var(--press-scale-sm))}
.ck svg{
  width:16px;height:16px;stroke:transparent;fill:none;stroke-width:2.6;
  stroke-linecap:round;stroke-linejoin:round;transition:stroke var(--fast);
}
.ck.on{background:var(--acc);box-shadow:none}
.ck.on svg{stroke:var(--on-acc)}

/* ------------------------------------------------------------- workout --- */
/* Workout header. In list mode it is pinned: pulled up over #app's top padding so it sits flush
   with the screen edge from the first pixel, and given the page's own ground plus a light blur so
   the rows scrolling underneath read as underneath. The connection indicator, when there is
   one, sits over its top (--conn) and its content starts below it. */
/* Stats' sticky index (Stats.jsx StatsIndex, P5): the page ground with the bars' frost, edge to
   edge, held under the status bar; each part keeps its heading clear of it when jumped to. */
.stats-index{
  position:sticky;top:calc(var(--sat) + var(--conn));z-index:20;
  margin:-6px calc(-1 * var(--pad)) 10px;padding:6px var(--pad) 8px;
  background:var(--bg);background:color-mix(in srgb,var(--bg) 94%,transparent);
  -webkit-backdrop-filter:saturate(180%) blur(10px);backdrop-filter:saturate(180%) blur(10px);
}
/* A jump to a part, and a control reached by Tab, stop clear of the sticky index. One root
   padding does both; a scroll-margin on the parts as well would add up to twice the gap. */
:root:has(.stats-index){scroll-padding-top:calc(var(--sat) + var(--conn) + 62px)}
.stats-sect+.stats-sect{margin-top:26px}
.stats-sect-h{font-size:var(--fs-title3);font-weight:700;letter-spacing:var(--ls-title);line-height:var(--lh-title);margin:0 2px 12px}
.whdr.stick{
  position:sticky;top:0;z-index:20;
  margin:calc(-1 * (var(--sat) + var(--conn) + 8px)) calc(-1 * var(--pad)) 6px;
  padding:calc(var(--sat) + var(--conn) + 8px) var(--pad) 0;
  background:var(--bg);background:color-mix(in srgb,var(--bg) 94%,transparent);
  -webkit-backdrop-filter:saturate(180%) blur(10px);backdrop-filter:saturate(180%) blur(10px);
}
.whdr.stick .hdr{margin-bottom:12px}
.whdr.stick .wprog{margin-bottom:10px}
@supports not ((backdrop-filter:blur(1px)) or (-webkit-backdrop-filter:blur(1px))){
  .whdr.stick{background:var(--bg)}
}
/* The workout's own header (v1.3.11): ⌄ (or the editor's ✕), the name with the clock and set
   count, ⋯, and a labelled Finish pill. The name block takes what is left and truncates; the pill
   never shrinks. */
.hdr.whdr-bar{align-items:center;gap:8px;margin:4px 0 12px}
.whdr-mid{flex:1;min-width:0;text-align:center}
.whdr-name{font-weight:600;font-size:var(--fs-callout);white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
/* The clock and set count may take a second line: in ru/uk the count is the long half and a
   one-line ellipsis cut exactly the 0/19 the line is there for. */
.whdr-mid .sub{font-size:var(--fs-footnote);margin-top:1px;font-variant-numeric:tabular-nums;display:-webkit-box;-webkit-box-orient:vertical;-webkit-line-clamp:2;line-clamp:2;overflow:hidden;overflow-wrap:anywhere;text-wrap:balance}
/* The gym the session is at (#808): small, in the clock line, a tap switches it. */
.whdr-gym{display:inline-flex;align-items:center;gap:3px;font-size:var(--fs-caption);line-height:1.3;color:var(--label-2);background:none;border:0;padding:0;margin-top:1px;max-width:100%;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
button.whdr-gym{color:var(--acc-ink);cursor:pointer}
.whdr-gym .icon,.whdr-gym svg{width:13px;height:13px;flex:none}
.gym-of-list .icon,.gym-of-list svg{width:13px;height:13px;vertical-align:-2px}
.btn.pill.whdr-finish{width:auto;flex:none;padding:8px 16px;border-radius:99px;font-size:var(--fs-subhead);max-width:40%;position:relative}
.btn.pill.whdr-finish::before{content:'';position:absolute;inset:-4px 0}   /* 38px pill, 46px target; vertical only so the ⋯ button keeps its edge */
/* Animations set to Small: the picture beside the exercise name, with an expand badge. */
.wthumb{position:relative;flex:none;width:48px;height:48px;border-radius:10px;overflow:hidden;padding:0}
.wthumb .thumb{width:48px;height:48px;border-radius:10px}
.wthumb .thumb-x{background:var(--surface-3)}
/* The compact layout's still (1.4.5): smaller, a quiet glance at which machine it is. */
.wthumb.dense,.wthumb.dense .thumb{width:40px;height:40px;border-radius:9px}
.wthumb:active{transform:scale(var(--press-scale-sm))}
.wthumb-x{
  position:absolute;inset-inline-end:3px;bottom:3px;width:16px;height:16px;border-radius:5px;
  display:flex;align-items:center;justify-content:center;font-size:.625rem;
  background:rgba(0,0,0,.55);color:#fff;--icon-stroke:2.4;
}
.exhd{align-items:center}
.wprog{height:4px;background:var(--surface-2);border-radius:99px;overflow:hidden;margin-bottom:16px}
.wprog i{display:block;height:100%;background:var(--acc);border-radius:99px;transition:width var(--med) var(--ease)}
/* The bar with the session's volume at its end (#774): 12 px tall where the bar is 4, so it takes
   8 px less margin and the header keeps the exact height it has without it. */
.wprog-row{display:flex;align-items:center;gap:8px;height:12px;margin-bottom:8px}
/* The explorer's muscle groups (#900): the chevron says the chip opens into its muscles below. */
.mx-groups .chip{display:inline-flex;align-items:center;gap:4px}
.mx-groups .chip .mx-chev{display:inline-block;font-size:.78em;opacity:.7}
/* A paused workout (#976): one calm line under the header, the clock's own colour, and Resume. */
.wpause{display:flex;align-items:center;gap:12px;padding:12px 14px;margin:0 0 12px;border-radius:var(--r-card);
  background:var(--surface);background:color-mix(in srgb,var(--orange) 14%,var(--surface))}
.wpause-i{display:grid;place-items:center;width:32px;height:32px;flex:none;border-radius:99px;background:var(--orange);color:#000;font-size:var(--fs-subhead)}
.wpause-m{flex:1;min-width:0}
.wpause-t{font-weight:600}
.whdr-paused{color:var(--orange);font-weight:600}
.wprog-row .wprog,.whdr.stick .wprog-row .wprog{flex:1;min-width:0;margin-bottom:0}
.whdr.stick .wprog-row{margin-bottom:2px}
.wvol{flex:none;font-size:var(--fs-caption);line-height:12px;color:var(--label-2);font-variant-numeric:tabular-nums;white-space:nowrap}
.exmedia{position:relative;border-radius:var(--r-lg);overflow:hidden;background:#fff;margin-bottom:12px}
.exmedia img{width:100%;height:320px;object-fit:contain;display:block}
.exmedia .gifhint,.exmedia .giftoggle{
  position:absolute;bottom:9px;display:inline-flex;align-items:center;gap:4px;
  background:rgba(0,0,0,.45);color:#fff;border-radius:99px;padding:5px 11px;
  font-size:var(--fs-caption);font-weight:500;
  -webkit-backdrop-filter:blur(12px);backdrop-filter:blur(12px);
}
.exmedia .gifhint{inset-inline-end:9px}
.exmedia .giftoggle{inset-inline-start:9px}
.exmedia .gifhint .icn,.exmedia .giftoggle .icn{font-size:var(--fs-footnote)}
/* your own photo or video on a built-in exercise (lib/ex-media.js): the switch to the animation
   sits top-end on the picture, clear of the play hint and the minimize toggle at the bottom */
.own-wrap{position:relative}
.own-wrap .own-flip{
  position:absolute;top:9px;inset-inline-end:9px;z-index:2;display:inline-flex;align-items:center;gap:4px;
  min-height:32px;background:rgba(0,0,0,.62);color:#fff;border:none;border-radius:99px;padding:5px 11px;
  font-size:var(--fs-caption);font-weight:500;cursor:pointer;
  transition:transform var(--fast),background var(--fast);
}
.own-wrap .own-flip:active{transform:scale(.96);background:rgba(0,0,0,.6)}
.own-wrap .own-flip .icn{font-size:var(--fs-footnote)}
.own-media{margin-top:4px}
/* superset: both exercises are on screen together, so the animations have to give way —
   at 180px you had to scroll a full screen between two exercises done back-to-back */
.exmedia.compact img{height:120px}
.exmedia.mini img{height:84px}
/* both the animation and the still failed to load: a neutral tile instead of the browser's
   broken-image glyph; same heights as the picture so the card does not jump. tap retries. */
.exmedia.broken{background:var(--surface-2)}
.exmedia-x{width:100%;height:320px;display:flex;align-items:center;justify-content:center;color:var(--label-3);font-size:2.125rem}
.exmedia.compact .exmedia-x{height:120px}
.exmedia.mini .exmedia-x{height:84px}
/* a custom exercise's own video (components/CustomMedia.jsx): the same box as a picture, on black
   so a clip that does not fill it is letterboxed like any player */
.exmedia video{width:100%;height:320px;object-fit:contain;display:block;background:#000}
.exmedia.compact video{height:120px}
.exmedia.mini video{height:84px}
.exmedia:has(> video){background:#000}
/* a catalogue animation: drawn on white, like the stills next to it */
.exmedia video.catvid,.exmedia:has(> video.catvid){background:#fff}

/* the link to a video or a guide (#246): a quiet action tile under the picture, or in its place.
   A <button>, so the reset of the browser's button look comes first. */
.exlink-card{
  display:flex;align-items:center;gap:12px;width:100%;text-align:start;font:inherit;border:0;
  background:var(--surface);border-radius:var(--r-card);
  padding:10px 14px;margin-bottom:12px;
  cursor:pointer;color:var(--label);
  transition:background var(--fast),transform var(--fast);
  user-select:none;-webkit-user-select:none;
}
.exlink-card:active{background:var(--press-fill)}
.exlink-icon{
  width:34px;height:34px;border-radius:9px;
  display:flex;align-items:center;justify-content:center;
  background:var(--surface-2);color:var(--label);font-size:1.125rem;flex:none;
}
.exlink-meta{flex:1;min-width:0;display:flex;flex-direction:column;gap:2px}
.exlink-title{
  font-size:var(--fs-subhead);font-weight:500;color:var(--label);line-height:1.25;
  white-space:nowrap;overflow:hidden;text-overflow:ellipsis;
}
/* a host name reads left to right in every language; text-align keeps it on the reading side */
.exlink-sub{
  font-size:var(--fs-caption);color:var(--label-2);line-height:1.2;text-align:start;unicode-bidi:plaintext;
  white-space:nowrap;overflow:hidden;text-overflow:ellipsis;
}
.exlink-arr{color:var(--label-3);font-size:.875rem;flex:none}
.exlink-card.mini{padding:6px 12px;gap:10px}
.exlink-card.mini .exlink-icon{width:28px;height:28px;font-size:var(--fs-subhead);border-radius:7px}
.exlink-card.mini .exlink-title{font-size:var(--fs-footnote)}

/* the editor's field (components/CustomMediaField.jsx): the row, a 36px thumb of the draft, the
   buttons beside it, the notes under it and the link input */
.cmf{margin-top:8px}
.cmf .lrow{padding-inline:4px}
.cmf-act{display:flex;align-items:center;gap:6px;flex:none}
.cmf-thumb .thumb{width:36px;height:36px;border-radius:8px}
.cmf-thumb .thumb-x{font-size:var(--fs-callout)}
.cmf-sub{display:inline-flex;align-items:center;gap:4px}
.cmf-sub .icn{font-size:var(--fs-footnote)}
.cmf-note{margin:0 4px 6px;line-height:1.35}
.cmf-link{margin-top:4px}
/* A logged workout's photos and videos (WorkoutMedia.jsx): a grid of posters with an Add tile,
   and the full-screen viewer they open in. Logical properties only, so RTL mirrors by itself. */
.wmedia{margin:4px 0 12px}
.wmedia-h{margin:0 0 6px}
.wmedia-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(72px,1fr));gap:8px}
.wmedia-item,.wmedia-add{
  position:relative;aspect-ratio:1;border:0;padding:0;border-radius:10px;overflow:hidden;
  background:var(--surface-2);color:var(--label-2);cursor:pointer;font:inherit;
}
.wmedia-item .thumb{width:100%;height:100%;border-radius:0;display:block}
.wmedia-item .thumb-x{font-size:var(--fs-title2)}
.wmedia-kind{
  position:absolute;inset-inline-end:5px;bottom:5px;width:22px;height:22px;border-radius:99px;
  display:flex;align-items:center;justify-content:center;background:rgba(0,0,0,.55);color:#fff;font-size:var(--fs-caption);
}
.wmedia-add{display:flex;flex-direction:column;align-items:center;justify-content:center;gap:4px;
  color:var(--acc-ink);font-size:var(--fs-caption2);line-height:1.2;text-align:center;padding:6px;
  border:1.5px dashed var(--sep)}
.wmedia-add .icn{font-size:var(--fs-title3)}
.wmedia-add:disabled{opacity:.5;cursor:default}
.wmedia-note{margin:6px 2px 0;line-height:1.35}
.wrow-media{display:inline-flex;align-items:center;gap:3px;font-size:var(--fs-caption);color:var(--label-2);flex:none}
/* A set's own form video (SetVideo.jsx): the film sheet, the badge under a set row, the player
   (inline under the row, or in a sheet), an exercise's strip of videos and two dates side by side. */
.fv-film{display:flex;flex-direction:column;gap:8px}
.fv-note{margin:10px 2px 0;line-height:1.35}
.fv-private{display:flex;gap:6px;align-items:flex-start}
.fv-private .icn{flex:none;margin-top:2px}
.fv-badge{
  display:inline-flex;align-items:center;gap:5px;margin-block:2px 4px;margin-inline-start:32px;
  border:0;border-radius:99px;padding:3px 10px;font:inherit;font-size:var(--fs-caption);font-weight:500;cursor:pointer;
  background:var(--surface-2);background:color-mix(in srgb,var(--acc) 14%,var(--surface-2));color:var(--acc-ink);
}
.fv-badge .icn{font-size:var(--fs-caption)}
.fv-badge.on{background:var(--acc);color:var(--on-acc)}
.fv-badge.on .dim{color:inherit;opacity:.75}
.fv-inline{margin:2px 0 8px}
.fv-player{display:flex;flex-direction:column;gap:6px}
.fv-stage{--fv-h:62vh;position:relative;background:#000;border-radius:12px;overflow:hidden;aspect-ratio:3/4;
  width:min(100%,calc(var(--fv-h) * var(--fv-r,.75)));align-self:center;margin-inline:auto;display:flex;align-items:center;justify-content:center}
.fv-player.compact .fv-stage{--fv-h:46vh}
.fv-stage video,.fv-stage img{width:100%;height:100%;object-fit:contain;display:block;background:#000}
.fv-x{color:#fff;opacity:.5;font-size:1.75rem}
.fv-msg{position:absolute;inset-inline:12px;bottom:12px;text-align:center;color:#fff;font-size:var(--fs-footnote);
  background:rgba(0,0,0,.55);border-radius:10px;padding:6px 10px}
.fv-msg:empty{display:none}
.fv-bar{display:flex;align-items:center;gap:6px;flex-wrap:wrap}
.fv-speed{display:inline-flex;gap:4px}
.fv-speed .chip{padding:4px 10px;font-variant-numeric:tabular-nums}
.fv-ask{display:flex;align-items:center;gap:8px;flex-wrap:wrap;font-size:.875rem}
.fv-ask>span{flex:1;min-width:140px;font-weight:600}
.fv-section{margin-top:4px}
.fv-strip{display:flex;gap:8px;overflow-x:auto;padding-bottom:4px;scroll-snap-type:x proximity;overscroll-behavior-x:contain}
.fv-strip::-webkit-scrollbar{display:none}
.fv-tile{flex:none;width:92px;border:0;padding:0;background:none;font:inherit;color:inherit;text-align:start;cursor:pointer;scroll-snap-align:start;border-radius:10px}
.fv-thumb{position:relative;display:block;width:92px;height:122px;border-radius:10px;overflow:hidden;background:var(--surface-2)}
.fv-thumb .thumb{width:100%;height:100%;border-radius:0;display:block;object-fit:cover}
.fv-date{display:block;font-size:var(--fs-caption);font-weight:600;margin-top:4px}
.fv-set{display:block;font-size:var(--fs-caption2);color:var(--label-2);white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.fv-pick{gap:8px;margin-top:8px;flex-wrap:wrap;align-items:center}
.fv-compare{display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:8px}
.fv-side{margin:0;min-width:0}
.fv-side .fv-stage{--fv-h:52vh}
.fv-side figcaption{display:flex;flex-direction:column;font-size:var(--fs-caption);margin-top:4px;min-width:0}
.fv-side figcaption .dim{white-space:nowrap;overflow:hidden;text-overflow:ellipsis}

.pp-selected{outline:3px solid var(--acc);outline-offset:-3px}
.pp-check{
  position:absolute;inset-inline-end:5px;top:5px;width:20px;height:20px;border-radius:99px;
  display:flex;align-items:center;justify-content:center;background:var(--acc);color:var(--on-acc);font-size:var(--fs-caption2);
}
.pp-cta{position:sticky;bottom:calc(var(--sab) + 10px);display:flex;justify-content:center;margin-top:14px}
.pp-compare{position:relative;flex:1;min-height:0;overflow:hidden;background:#000;touch-action:none}
.pp-img{
  position:absolute;inset:0;width:100%;height:100%;object-fit:contain;background:#000;
  -webkit-user-select:none;user-select:none;
}
.pp-handle{
  position:absolute;inset-block:0;transform:translateX(-50%);width:0;
  display:flex;align-items:center;justify-content:center;pointer-events:none;
}
.pp-handle::before{content:'';position:absolute;inset-block:0;width:2px;background:#fff;box-shadow:0 0 0 1px rgba(0,0,0,.3)}
.pp-grip{flex:none;width:36px;height:36px;border-radius:99px;background:#fff;box-shadow:0 1px 6px rgba(0,0,0,.4)}
.pp-label{
  position:absolute;bottom:14px;font-size:var(--fs-caption);font-weight:600;color:#fff;
  background:rgba(0,0,0,.55);padding:4px 9px;border-radius:99px;pointer-events:none;
}
.pp-label-before{inset-inline-start:10px}
.pp-label-after{inset-inline-end:10px}
.wrow-media .icn{font-size:var(--fs-footnote)}
/* The progress-photo gallery (#949): two add buttons, a line on top, the photo-days chart and one
   grid cut into months, each photo with its date on it. */
.pp-actions{display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:12px}
.pp-actions .btn{min-width:0}
.pp-nudge{display:flex;align-items:center;gap:8px;margin:0 2px 14px;font-size:var(--fs-footnote);color:var(--label-2);line-height:var(--lh-small)}
.pp-nudge .icn{flex:none;color:var(--acc-ink)}
.pp-nudge.done{color:var(--label)}
.pp-activity{margin-bottom:18px}
.pp-month{margin-bottom:18px}
.pp-month .sec{margin:0 2px 8px}
.pp-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(96px,1fr));gap:6px}
.pp-tile{aspect-ratio:3/4;border-radius:12px;scroll-margin-block:96px;transition:transform var(--fast) var(--ease)}
.pp-tile:active{transform:scale(var(--press-scale-card))}
.pp-tile .thumb{object-fit:cover}
.pp-pill{
  position:absolute;font-size:var(--fs-caption2);font-weight:600;color:#fff;font-variant-numeric:tabular-nums;
  background:rgba(0,0,0,.55);-webkit-backdrop-filter:blur(8px);backdrop-filter:blur(8px);
  padding:3px 8px;border-radius:99px;pointer-events:none;white-space:nowrap;line-height:1.3;
}
.pp-tile-date{inset-inline-start:5px;bottom:5px}
.pp-flash{animation:pp-flash .9s var(--ease)}
@keyframes pp-flash{0%,100%{box-shadow:0 0 0 0 transparent}30%{box-shadow:0 0 0 3px var(--acc)}}
.pp-check{font-variant-numeric:tabular-nums;font-weight:700;color:var(--on-acc)}
/* Adding photos, one at a time with each its own day (#940). */
.pp-preview{height:min(34vh,260px);border-radius:var(--r-lg);overflow:hidden;background:var(--surface-2);
  display:flex;align-items:center;justify-content:center;color:var(--label-3);font-size:1.75rem}
.pp-preview img{width:100%;height:100%;object-fit:contain;display:block}
.pp-step{display:flex;align-items:center;justify-content:center;gap:16px;margin-top:8px;font-variant-numeric:tabular-nums}
.pp-warn{color:var(--orange)}
.pp-redate{display:inline-flex;align-items:center;gap:6px;border:0;background:rgba(255,255,255,.12);color:#fff;
  font:inherit;font-size:.875rem;padding:6px 12px;border-radius:99px;cursor:pointer}
.pp-redate .icn{font-size:var(--fs-caption);opacity:.8}
/* The comparison (#950): cells of one shape in centred rows, or the slider; a photo can be dragged. */
.pcmp-stage{flex:1;min-height:0;display:flex;align-items:center;justify-content:center;padding:12px;overflow:hidden}
.pcmp-rows{display:flex;flex-direction:column;gap:6px;align-items:center}
.pcmp-row{display:flex;justify-content:center}
.pcmp-cell{position:relative;border-radius:12px;overflow:hidden;background:#1c1c1e;touch-action:none;cursor:grab}
.pcmp-cell:active{cursor:grabbing}
.pcmp-cell img{width:100%;height:100%;object-fit:cover;display:block;-webkit-user-select:none;user-select:none;pointer-events:none}
.pcmp-cell .pp-pill{inset-inline-start:8px;bottom:8px;font-size:var(--fs-caption)}
.pcmp-slider{flex:none;border-radius:16px}
.pcmp-slider .pp-img{object-fit:cover}
.pcmp-slider .pp-pill{bottom:12px;font-size:var(--fs-caption)}
.pcmp-slider:focus-visible{outline:2px solid var(--acc);outline-offset:3px}
.pcmp-foot{flex:none;padding:8px 16px 12px;display:flex;justify-content:center}
.pcmp-foot .seg{width:min(100%,320px)}
/* The camera (#951): the frame shown whole, the earlier photo laid exactly over it. */
.pc-stage{position:relative;flex:1;min-height:0;overflow:hidden;background:#000}
.pc-video,.pc-shot{position:absolute;inset:0;width:100%;height:100%;object-fit:contain;display:block}
.pc-video.mirror{transform:scaleX(-1)}
.pc-ghost{position:absolute;object-fit:cover;pointer-events:none;-webkit-user-select:none;user-select:none;transition:opacity var(--fast) linear}
.pc-wait{position:absolute;inset:0;display:flex;align-items:center;justify-content:center;color:rgba(255,255,255,.7);font-size:var(--fs-footnote)}
.pc-msg{position:absolute;inset:0;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:14px;padding:24px;text-align:center}
.pc-msg>.icn{font-size:2.125rem;opacity:.6}
.pc-msg p{margin:0;max-width:30ch;line-height:var(--lh-small);color:rgba(255,255,255,.85)}
.pc-controls{flex:none;padding:10px 16px 14px;display:flex;flex-direction:column;gap:10px}
.pc-review{flex-direction:row}
.pc-review .btn{flex:1}
.pc-dark{color:#fff;background:rgba(255,255,255,.12)}
.pc-row{display:grid;grid-template-columns:1fr auto 1fr;align-items:center}
.pc-side{justify-self:start;display:inline-flex;align-items:center;gap:6px;border:0;border-radius:99px;padding:8px 12px;
  background:rgba(255,255,255,.12);color:#fff;font:inherit;font-size:var(--fs-footnote);cursor:pointer}
.pc-side.on{background:#fff;color:#000}
.pc-side:disabled{opacity:.4;cursor:default}
.pc-spacer{visibility:hidden}
.pc-shutter{width:72px;height:72px;border-radius:50%;border:4px solid #fff;background:#fff;box-shadow:inset 0 0 0 3px #000;
  cursor:pointer;transition:transform var(--fast) var(--ease)}
.pc-shutter:active{transform:scale(var(--press-scale-sm))}
.pc-shutter:disabled{opacity:.4;cursor:default}
.pc-opacity{display:flex;align-items:center;gap:10px;color:rgba(255,255,255,.8)}
.pc-opacity input{flex:1;accent-color:#fff}
.pc-picks{display:flex;gap:8px;overflow-x:auto;padding-bottom:2px;overscroll-behavior-x:contain}
.pc-picks::-webkit-scrollbar{display:none}
.pc-pick{flex:none;width:52px;height:68px;border-radius:10px;overflow:hidden;border:2px solid transparent;padding:0;background:#1c1c1e;cursor:pointer;color:#fff;font:inherit;font-size:var(--fs-caption)}
.pc-pick .thumb{width:100%;height:100%;object-fit:cover;border-radius:0;display:block}
.pc-pick.on{border-color:#fff}
@media (prefers-reduced-motion: reduce){.pp-flash{animation:none;outline:3px solid var(--acc)}.pp-tile,.pc-shutter{transition:none}}
.mviewer{
  position:absolute;inset:0;background:#000;color:#fff;display:flex;flex-direction:column;
  padding:var(--sat) 0 var(--sab);animation:pop-fade .2s var(--ease);
}
@keyframes pop-fade{from{opacity:0}to{opacity:1}}
.mviewer-bar{display:flex;align-items:center;justify-content:space-between;padding:6px 8px;flex:none}
.mviewer-acts{display:flex;gap:4px}
.mviewer .iconbtn{color:#fff;background:rgba(255,255,255,.12)}
.mviewer-count{font-size:.875rem;font-variant-numeric:tabular-nums;opacity:.85}
.mviewer-stage{flex:1;min-height:0;display:flex}
.exmedia.viewer{flex:1;min-width:0;margin:0;border-radius:0;background:#000;display:flex;align-items:center;justify-content:center}
.exmedia.viewer img,.exmedia.viewer video{width:100%;height:100%;max-height:100%;object-fit:contain;background:#000}
.exmedia.viewer .exmedia-x{height:100%;color:rgba(255,255,255,.5)}
.mviewer-nav{display:flex;justify-content:space-between;padding:8px 12px;flex:none}
[dir="rtl"] .mviewer-nav .icn{transform:scaleX(-1)}
.mviewer-ask{flex:none;padding:12px 16px;background:rgba(255,255,255,.08)}
.mviewer-ask-t{font-weight:600;margin-bottom:10px}
.mviewer-ask-b{display:flex;gap:8px;justify-content:flex-end}

.sethead{
  display:flex;align-items:center;gap:8px;padding:0 0 6px;
  font-size:var(--fs-caption);color:var(--label-2);font-weight:500;letter-spacing:0;
}
.sethead .n-sp{width:24px;flex:none}
.sethead .w-sp{flex:1.4;text-align:center}
.sethead .r-sp{flex:1;text-align:center}
/* Cardio's second heading switches Speed and Distance (#887): it reads as the heading it is,
   with a small swap glyph, and a hit area as tall as the row of headings. */
.sethead .hd-swap{all:unset;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;gap:3px;
  min-height:24px;padding:0 4px;border-radius:6px;color:inherit;font:inherit;text-decoration:underline dotted;text-underline-offset:3px}
.sethead .hd-swap svg{font-size:.85em;opacity:.7}
.sethead .hd-swap:focus-visible{outline:2px solid var(--acc);outline-offset:1px}
.sethead .eff-sp{text-align:center}
.sethead .ck-sp{width:30px;flex:none}
.setrow{display:flex;align-items:center;gap:8px;padding:6px 0;position:relative}
.setrow+.setrow::before{
  content:'';position:absolute;inset-inline-start:32px;inset-inline-end:0;top:0;height:var(--hair);background:var(--sep);
}
.setph{margin:8px 0 2px;font-size:var(--fs-caption);font-weight:500;color:var(--label-2);display:flex;align-items:center;gap:10px}
.setph::after{content:'';flex:1;height:1px;background:var(--sep)}
.setsep{height:1px;background:var(--sep);margin:9px 0}
/* the per-side wrapper carries its own .n (the set number in front of the L/R rows) */
.setrow .n,.setrow-side>.n{
  width:24px;height:24px;border-radius:50%;background:var(--surface-2);color:var(--label-2);
  display:flex;align-items:center;justify-content:center;font-size:var(--fs-caption);font-weight:500;flex:none;
  position:relative;padding:0;border:0;font-family:inherit;cursor:pointer;
  transition:background var(--fast),color var(--fast);
}
.setrow .stp.w{flex:1.4;min-width:0}
.setrow .stp.r{flex:1;min-width:0}
/* The number outranks the buttons in every set row, not only the ones with an effort column
   that #235 covered: a 320 px phone left 0–6 px for the reps number and showed 102.5 as "102",
   and the cardio row's 10.5 km/h read "10" at 368 px (QA C2, C21, C24). The field reserves the
   widest value it shows at its font — "227.5" kg, "100" reps or "10.5" km/h (`--num`, incl.
   the field's 4 px padding and 2 px against font rounding) — and the two buttons give up width
   first, down to an 18 px floor, before anything is clipped. The cell itself is never narrower
   than number + two floors, so the row's flex hands a starving cell width from the others
   instead of clipping its buttons. */
.setrow .stp button{width:32px;height:44px}
/* Only the weight/reps buttons: `.effcell-stp` is a `.stp` too, and its value is a `<button>`,
   so a rule on `.setrow .stp button` would outrank `.effcell-stp .val` and stop the value from
   filling the cell (it bunched left with dead space next to it at desktop widths). */
.setrow .stp.w button,.setrow .stp.r button{flex:0 1 auto;min-width:var(--btn-floor)}
/* Settings → Text size (1.4.5): a set row's numbers grow with the text up to Large (×1.12) and no
   further, and their columns (`--num`) with them: at Larger and Largest the labels around them keep
   growing, but "227.5" and "10.5" still fit between the − and + of a 390 px row instead of
   clipping to "10.!". Smallest shrinks them as it shrinks everything. --text-k: lib/display-prefs.js. */
.setrow,.sethead{--num-k:min(var(--text-k, 1), 1.12)}
.setrow .stp .num{font-size:min(var(--fs-body), calc(17px * 1.12))}
.setrow .stp.w,.sethead .w-sp{--num:calc(48px * var(--num-k))}
.setrow .stp.r,.sethead .r-sp{--num:calc(39px * var(--num-k))}
.setrow .stp.w,.setrow .stp.r,.sethead .w-sp,.sethead .r-sp{--btn-floor:18px;min-width:calc(var(--num) + 2*var(--btn-floor))}
/* no buttons (Workout controls → steppers off): the number alone is the floor. The header
   carries the same `plain` so its columns freeze where the cells do. */
.setrow .stp.plain,.sethead.plain .w-sp,.sethead.plain .r-sp{--btn-floor:0px}
.setrow .stp.w .val,.setrow .stp.r .val{min-width:var(--num)}
/* A timed hold logs the seconds in the first column and the load in the second, so the two
   columns swap roles: the load carries "227.5" and needs the wider reserve and the bigger share,
   the seconds column "120". Without the swap the load input was 35 px for a 41.7 px "102.5" at
   368 and 412 px — "102.5 kg" read "102.!" — while the seconds column sat on 67 px for "120". */
.setrow.timed .stp.w,.sethead.timed .w-sp{flex:1;--num:calc(39px * var(--num-k))}
.setrow.timed .stp.r,.sethead.timed .r-sp{flex:1.4;--num:calc(48px * var(--num-k))}
/* The effort column is a single tap-to-pick button, not a stepper. It is a direct flex child
   of the row (like the .stp cells), carrying its own column width via flex. `align-self` and
   a fixed height stop the row from stretching it taller than the weight/reps cells; it is NOT
   inside `.stp`, so the stepper's 32px fixed button width (which wrapped "RIR") never applies. */
/* flex-basis:0 so the button's width comes from its flex share, not its text, and the column
   never jumps between an empty "RIR" and a logged "2". The unrated state uses `.is-empty`, not
   the generic `.empty` (which is a full-page empty-state with 44px padding — sharing that name
   inflated the cell to ~90px). */
.setrow .effcell,.sethead .eff-sp{flex:.8 1 0;min-width:0}
/* The whole effort column — empty cell, logged cell and header label alike, so the row does not
   jump when a rating is added and the label does not drift — never goes below what the logged
   stepper needs at its floor: 28 px value + two 16 px buttons + the 1.5 px borders. The row's
   flex hands the difference back to weight and reps, whose own buttons shrink for it. */
.setrow .effcell,.setrow .effcell-stp,.setrow.eff3 .effcell-stp,.sethead .eff-sp{min-width:64px}
.effcell{
  box-sizing:border-box;height:44px;border-radius:10px;
  background:var(--surface-2);border:1.5px solid transparent;
  color:var(--label);font-size:var(--fs-subhead);font-weight:600;letter-spacing:-.01em;
  font-variant-numeric:tabular-nums;white-space:nowrap;line-height:1;
  display:flex;align-items:center;justify-content:center;
  transition:background var(--fast),transform var(--fast),border-color var(--fast);
}
.effcell:active{transform:scale(var(--press-scale-sm))}
.effcell.is-empty{color:var(--label-2);font-weight:500;font-size:var(--fs-caption);letter-spacing:.02em}
/* a logged rating becomes a −/value/+ stepper, tinted by its effort band: the band colour
   fills the cell at low opacity (set inline via color-mix), borders it, and colours the value.
   the +/− buttons step 0.5 on the profile's scale; the value opens the picker. it carries the
   same column flex as the plain .effcell so the row does not jump when a rating is added. */
.setrow .effcell-stp,.setrow.eff3 .effcell-stp{
  height:44px;border-radius:10px;border:1.5px solid transparent;
  transition:background var(--fast),border-color var(--fast);
}
.effcell-stp button{color:inherit}
.effcell-stp>button[aria-label="Decrease"],
.effcell-stp>button[aria-label="Increase"]{width:26px;height:44px;font-size:var(--fs-subhead);opacity:.85;flex:0 1 auto;min-width:16px}
/* the value is the tap target for the picker, so it keeps a 28 px finger's width for "8.5" and
   the −/+ shrink first — on a 368 px phone it had collapsed to 4 px under its own digits, and a
   tap on the number stepped the rating instead of opening the picker (QA C22) */
.effcell-stp .val{
  flex:1;min-width:28px;display:flex;align-items:center;justify-content:center;
  font-size:var(--fs-subhead);font-weight:600;letter-spacing:-.01em;
  font-variant-numeric:tabular-nums;line-height:1;align-self:stretch;color:inherit;
}
.effcell-stp .val:active{background:var(--surface-3)}
/* the effort cell needs less room now (one short value, no +/- buttons), so weight/reps keep
   more of the row on narrow phones than they did when three steppers had to share it */
.setrow .effcell-stp,.setrow.eff3 .effcell-stp{flex:.8 1 0}
.setrow.eff3 .effcell-stp{flex:.7 1 0}
.setrow.eff3,.sethead.eff3{gap:6px}
.setrow.eff3 .stp.w,.sethead.eff3 .w-sp{flex:1.4}
.setrow.eff3 .stp.r,.sethead.eff3 .r-sp{flex:1.1}
.setrow.eff3 .effcell,.sethead.eff3 .eff-sp{flex:.7 1 0}
.setrow.eff3 .stp.w button,.setrow.eff3 .stp.r button{width:26px}
.setrow.eff3 .stp .num{font-size:min(.875rem, calc(14px * 1.12))}
/* the same reserved widths as a plain row's, at the smaller font */
.setrow.eff3 .stp.w,.sethead.eff3 .w-sp{--num:calc(41px * var(--num-k))}
.setrow.eff3 .stp.r,.sethead.eff3 .r-sp{--num:calc(30px * var(--num-k))}
/* A cardio row with the incline is eff3 too, and its middle column is the speed or distance:
   "10.5" needs more than a reps count, at 360 px it read "10.!" (full QA 146). The incline beside
   it gives the width back. */
.setrow.eff3 .stp.r.dec,.sethead.eff3 .r-sp.dec{--num:calc(36px * var(--num-k))}
.setrow.eff3 .effcell-stp>button[aria-label="Decrease"],
.setrow.eff3 .effcell-stp>button[aria-label="Increase"]{width:22px}
.setrow.eff3 .effcell-stp .val{font-size:.875rem}
/* effort quick picker sheet: colour-coded preset buttons, hardest (purple) first */
/* effort picker: the ⋯-menu list with the value in the icon square, tinted per band; the
   exact-value row carries the same stepper as the logged cell in the set row. */
.effpick.menu-list .menu-item .effpick-n{
  background:var(--bc);color:#fff;font-size:var(--fs-footnote);font-weight:700;letter-spacing:-.02em;
  font-variant-numeric:tabular-nums;
}
.effpick .menu-item.on{background:var(--surface);background:color-mix(in srgb,var(--bc) 14%,var(--surface))}
.effpick .menu-on.is-on{color:var(--bc)}
.effpick .effpick-free{padding-inline-end:8px}
.effpick .effpick-free .stp{flex:none;width:148px}
.effpick .effpick-free .stp .num{font-size:var(--fs-body);font-weight:600}
.effpick .effpick-free .stp .num::placeholder{color:var(--label-3);font-weight:500}
/* A ticked set fades back. Its parts fade, not the row: the number keeps full opacity and is drawn
   in the faded colours instead, so the set-vs-last arrow and the failure mark on it stay readable
   (at .45 the light theme's arrow was 2:1). The look is the same as the old row opacity. */
.setrow.done>*:not(.n){opacity:.6}
/* .45 left the text at 1.8 to 3.1:1. At .6 the --label text holds 5.7:1 (light) and the units and
   empty cells, which are --label-2 and would fade to ~2.5:1, take --label so they land the same. */
.setrow.done .stp .val i,.setrow.done .effcell.is-empty{color:var(--label)}
.setrow.done .n{background:var(--acc);color:var(--on-acc)}

/* Swipe on sets (v1.3.11, components/SwipeRow.jsx). The row slides over two panes: Copy at the
   start of the line, Delete at its end, each as wide as the swipe has gone and zero wide at rest.
   pan-y leaves vertical scroll to the browser and hands sideways moves to the row. */
.swrow{position:relative;overflow:hidden;border-radius:10px;touch-action:pan-y;-webkit-touch-callout:none}
.swrow.dragging{-webkit-user-select:none;user-select:none}
/* Plan's lists (v1.3.11): the row is a whole .item card, so the swipe clips to the card's corners */
.swrow.swrow-item{border-radius:var(--r-card)}
.swfront{position:relative;z-index:1;background:var(--surface)}
/* Its own layer only while it moves: on every row it was a layer per set (#431). */
.swrow.dragging .swfront,.swrow.go-del .swfront,.swrow.go-cp .swfront{will-change:transform}
.swpane{position:absolute;top:0;bottom:0;width:0;overflow:hidden;z-index:0}
.swpane.del{inset-inline-end:0;background:linear-gradient(rgba(255,69,58,0.22),rgba(255,69,58,0.22)),var(--surface);background:color-mix(in srgb,var(--red) 22%,var(--surface))}
.swpane.cp{inset-inline-start:0;background:var(--acc-soft)}
.swpane button{position:absolute;top:0;bottom:0;width:76px;padding:0;color:#fff;transition:width .16s var(--ease)}
.swpane.del button{inset-inline-end:0;background:var(--red)}
.swpane.cp button{inset-inline-start:0;background:var(--acc);color:var(--on-acc)}
.swpane.armed button{width:100%}
.swpane .lab{position:absolute;top:0;bottom:0;width:76px;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:2px;font-size:var(--fs-caption)}
.swpane.del .lab{inset-inline-start:0}
.swpane.cp .lab{inset-inline-end:0}
.swpane .lab .icn{font-size:1.3125rem;transform:scale(.8);transition:transform .16s var(--ease)}
.swpane .lab b{font-weight:500}
.swpane.armed .lab .icn{transform:scale(1)}
.swpane.armed .lab b{font-weight:800}
/* The last set cannot go: the delete side shows grey and never fills. */
.swpane.del.dis{background:var(--surface-2)}
.swpane.del.dis button{background:var(--surface-3);color:var(--label-3)}
.swpane.del.dis.armed button{width:76px}
.swrow.flash .swfront{animation:swflash .4s ease}
@keyframes swflash{0%,35%{background:linear-gradient(var(--acc-line),var(--acc-line)),var(--surface);background:color-mix(in srgb,var(--acc) 28%,var(--surface))}100%{background:var(--surface)}}
.swrow.flash-red .swfront{animation:swflashr .5s ease}
@keyframes swflashr{0%,35%{background:linear-gradient(rgba(255,69,58,0.22),rgba(255,69,58,0.22)),var(--surface);background:color-mix(in srgb,var(--red) 22%,var(--surface))}100%{background:var(--surface)}}
/* The first-use hint under the row it nudged. */
.swhint{display:flex;justify-content:center;padding:4px 0 6px}
.swhint button{display:inline-flex;align-items:center;gap:8px;background:var(--acc-soft);color:var(--acc-ink);border-radius:99px;padding:7px 12px;font-size:var(--fs-footnote);font-weight:600;animation:swhintin .3s var(--ease);text-align:start}
.swhint .icn{font-size:var(--fs-subhead);flex:none}
.swhint .icn:last-child{opacity:.7}
@keyframes swhintin{from{opacity:0;transform:translateY(-4px)}}
.vh{position:absolute!important;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0 0 0 0);white-space:nowrap;border:0}

/* one-sided (unilateral) sets (issue #60): the set number sits beside a two-row L/R stack, each
   side its own weight/reps/effort + done tick. The two inner rows reuse .setrow so their columns
   line up with the header exactly like a straight set — only the leading .n circle is replaced by
   a small L/R badge of the same width. */
.setrow-side{display:flex;align-items:center;gap:8px;padding:4px 0;position:relative}
.setrow-side+.setrow-side::before{content:'';position:absolute;inset-inline-start:32px;inset-inline-end:0;top:0;height:var(--hair);background:var(--sep)}
.setrow-side>.n{align-self:center}
.setrow-side .side-rows{flex:1;min-width:0;display:flex;flex-direction:column}
/* inner side rows: no leading number circle (the badge takes its place), no top hairline between
   the two sides of the same set — they read as one unit. */
.setrow-side .setrow.side{padding:4px 0}
.setrow-side .setrow.side+.setrow.side::before{display:none}
.sidetag{
  width:24px;height:24px;border-radius:8px;background:var(--surface-2);color:var(--label-3);
  display:flex;align-items:center;justify-content:center;font-size:var(--fs-caption2);font-weight:600;flex:none;
}
/* A one-sided row with an effort column is the tightest line in the app: set number, L/R badge,
   two steppers, effort, tick. On a narrow phone the reps stepper's two buttons took all of its
   width and the number between them was gone (issue #235, 368 px). The number outranks the
   buttons here: slimmer buttons, tighter gaps, and reps gets the same share as the weight. */
.setrow-side .setrow.side.eff3{gap:4px}
.setrow-side .setrow.side.eff3 .stp.r{flex:1.4}
.setrow-side .setrow.side.eff3 .effcell,.setrow-side .setrow.side.eff3 .effcell-stp{flex:.6 1 0}
.setrow-side .setrow.side.eff3 .stp.w button,.setrow-side .setrow.side.eff3 .stp.r button{width:20px}
/* The header is laid out like a straight row, but in front of an L/R row's weight cell sit the
   set number, its gap AND the side badge, so over per-side rows the labels stood 17–23 px left
   of their cells (QA C5). `.per-side` (set by Workout.jsx) widens the number slot by the badge
   and takes the badge's gap as its own, so header and rows share one column track; with an
   effort column it also mirrors the side rows' own shares (reps 1.4, effort .6). */
.sethead.per-side .n-sp{width:56px}
.sethead.per-side.eff3{gap:4px}
.sethead.per-side.eff3 .r-sp{flex:1.4}
.sethead.per-side.eff3 .eff-sp{flex:.6 1 0}
@media (max-width:400px){
  /* the same squeeze on a plain row, where the list view's own inset costs the last pixels */
  .setrow.eff3 .stp.w button,.setrow.eff3 .stp.r button{width:21px}
  .setrow.eff3 .stp.r,.sethead.eff3 .r-sp{flex:1.25}
  .setrow-side{gap:5px}
  /* and on every L/R row, with or without an effort column — the default profile (no effort,
     buttons on) lost the per-side reps number the same way at 320 and 368 px (QA C2, C3) */
  .setrow-side .setrow.side{gap:4px}
  .setrow-side .setrow.side .sidetag{width:20px}
  /* its number grows with the text only up to Large, like every set row's (--num-k above): at
     Largest a rem-sized "12.5" outgrew its fixed 41 px and read "12.!" (QA 1.4.5, 360 px) */
  .setrow-side .setrow.side .stp .num{font-size:min(.875rem, calc(14px * var(--num-k)))}
  .setrow-side .setrow.side .stp.w,.sethead.per-side .w-sp{--num:calc(41px * var(--num-k))}
  .setrow-side .setrow.side .stp.r,.sethead.per-side .r-sp{--num:calc(30px * var(--num-k))}
  .setrow-side .side-rows .setrow.side .stp.w button,.setrow-side .side-rows .setrow.side .stp.r button{width:18px}
  /* number 24 + gap 5 + badge 20; the row's 4 px gap is the header's too */
  .sethead.per-side{gap:4px}
  .sethead.per-side .n-sp{width:49px}
}
/* The effort column steps down twice on the way to a narrow screen, not once. Its −/+ are gone
   below 360 px (see the 359 px query), and from 366 px an L/R row carries them at full size in a
   sets card two insets deep — in a list unit, or in a superset card. In between it could do
   neither: the 64 px the pill needs for a 28 px value and two 16 px button floors left the row
   6, 5, 4, 3, 2 and 1 px wider than its card's content box at 360–365 px, so its done tick sat
   in the card's side padding. The −/+ give way there too, to a 12 px floor — they are what the
   cell sheds first, a pixel further down they go altogether — and the row keeps everything that
   carries meaning: the rating stays a 28 px tap target, the weight and reps columns keep their
   numbers, their buttons and their floors, and the header keeps its single line ("WEIGHT (KG)"
   has 1.5 px to spare in a 77 px column and would wrap if the weight column paid instead).
   An L/R row in a superset in the list view has no −/+ to shrink below 430 px; the rule for it
   below is more specific and keeps the cell at 34 px. */
@media (min-width:360px) and (max-width:365px){
  .setrow.side .effcell,.setrow.side .effcell-stp,.sethead.per-side .eff-sp{min-width:56px}
  .setrow.side .effcell-stp>button[aria-label="Decrease"],
  .setrow.side .effcell-stp>button[aria-label="Increase"]{min-width:12px}
}
/* An L/R row with an effort column inside a superset in the list view sits behind three insets
   (unit, superset card, sets card). It used to drop the RIR −/+ here and hand the width to an
   oversized weight cell — but the rating is the field you reach for most on a unilateral set, so
   it keeps the same −/+ stepper a normal row has, just shrunk, and the weight cell pays for it
   instead. The effort cell reserves its 28 px value plus two 12 px button floors (≈54 px); the
   weight column gives up the matching width (a per-side weight is one limb's load, so its 48 px
   reserve was generous), so the row's total is unchanged and everything still fits at 412 px. */
@media (max-width:429px){
  .wl-unit .ss-card .setrow.side .effcell-stp>button[aria-label="Decrease"],
  .wl-unit .ss-card .setrow.side .effcell-stp>button[aria-label="Increase"]{min-width:12px}
  .wl-unit .ss-card .setrow.side .effcell,.wl-unit .ss-card .setrow.side .effcell-stp,.wl-unit .ss-card .sethead.per-side .eff-sp{min-width:54px}
  /* reclaim the +/-'s room from the weight column: a slimmer number reserve and tighter button
     floors, the same shape the 320 px step-down below already gives weight on these rows */
  .wl-unit .ss-card .setrow.side.eff3 .stp.w:not(.plain),.wl-unit .ss-card .sethead.per-side.eff3:not(.plain) .w-sp{--btn-floor:12px}
  .wl-unit .ss-card .setrow.side.eff3 .stp.w,.wl-unit .ss-card .sethead.per-side.eff3 .w-sp{--num:33px}
  .wl-unit .ss-card .setrow.side.eff3 .stp.w button{width:18px}
}
/* Below 360 px a row with an effort column cannot hold three numbers and six buttons: with the
   set number, tick and gaps gone a card leaves ~178 px, and 102.5 / 12 / 8.5 at their floors need
   ~197. The effort −/+ give way there on every row — the value stays (26 px for "8.5" plus the
   border), still opens the picker on tap, and the picker's exact row steps in halves as before;
   weight and reps keep their buttons. */
@media (max-width:359px){
  .setrow .effcell-stp>button[aria-label="Decrease"],.setrow .effcell-stp>button[aria-label="Increase"]{display:none}
  .setrow .effcell,.setrow .effcell-stp,.setrow.eff3 .effcell-stp,.sethead .eff-sp,
  .wl-unit .ss-card .setrow.side .effcell,.wl-unit .ss-card .setrow.side .effcell-stp,.wl-unit .ss-card .sethead.per-side .eff-sp{min-width:29px}
  .setrow .effcell-stp .val{min-width:26px}
  /* an L/R row with an effort column is still over by 14 px in a card at 320 px (badge 20, 77 + 66 +
     29 for the three cells, tick 30, four gaps): one notch further there — 16 px button floors
     and a 13 px number — and it fits with two pixels to spare. Not with the buttons off (`plain`),
     where the number alone is the floor. */
  .setrow-side .setrow.side.eff3 .stp.w:not(.plain),.setrow-side .setrow.side.eff3 .stp.r:not(.plain),.sethead.per-side.eff3:not(.plain) .w-sp,.sethead.per-side.eff3:not(.plain) .r-sp{--btn-floor:16px}
  /* 13 px at most: the row has no room to grow with the text here (QA 1.4.5, Largest read "12.!") */
  .setrow-side .setrow.side.eff3 .stp .num{font-size:min(var(--fs-footnote), 13px)}
  .setrow-side .setrow.side.eff3 .stp.w,.sethead.per-side.eff3 .w-sp{--num:38px}
  .setrow-side .setrow.side.eff3 .stp.r,.sethead.per-side.eff3 .r-sp{--num:28px}
  /* A weighted timed hold has one control more than a straight row (the play button before the
     tick) and was 15 px over at 320 px with the full-size floors: seconds ("120") and the load
     ("102.5") at the 14 px size and 16 px button floors, as an effort row does. */
  .setrow.timed .stp .num{font-size:.875rem}
  .setrow.timed .stp.w,.sethead.timed .w-sp{--num:30px}
  .setrow.timed .stp.r,.sethead.timed .r-sp{--num:41px}
  .setrow.timed .stp.w:not(.plain),.setrow.timed .stp.r:not(.plain),.sethead.timed:not(.plain) .w-sp,.sethead.timed:not(.plain) .r-sp{--btn-floor:16px}
}
/* a side row is a .setrow, so its children already fade; fading the row too stacked to .36 */
.setrow.side.done .sidetag{background:var(--acc);color:var(--on-acc)}

/* drop-set drops / rest-pause bursts riding on a work row, editable like the row itself
   (issue: drop-sets & rest-pause) */
/* Cardio's effort chip (Q5): a quiet pill under the row until rated, then the value in its effort
   colour. 28px tall to sit light under the row; the ::before lends it a 40px tap area. */
.cardio-eff-line{display:flex;padding-inline:32px 0;margin:-3px 0 5px}
.cardio-eff{position:relative;display:inline-flex;align-items:center;gap:5px;height:28px;padding:0 11px 0 9px;border-radius:99px;
  border:1px dashed var(--label-3);background:transparent;color:var(--label-2);font:inherit;font-size:var(--fs-caption);font-weight:500;
  font-variant-numeric:tabular-nums;white-space:nowrap;cursor:pointer;transition:transform 160ms var(--ease),background-color 160ms ease}
.cardio-eff::before{content:'';position:absolute;inset:-6px -2px}
.cardio-eff .icn{font-size:var(--fs-footnote)}
.cardio-eff.on{border-style:solid;border-color:var(--eff);color:var(--eff);background:var(--surface-2);background:color-mix(in srgb,var(--eff) 16%,var(--surface-2));font-weight:600}
.cardio-eff:active:not(:disabled){transform:scale(var(--press-scale))}
.cardio-eff:disabled{opacity:.45;cursor:default}
.cardio-eff:focus-visible{outline:2px solid var(--acc);outline-offset:2px}
.focus-cardio-eff{display:flex;justify-content:center;margin-top:10px}
.focus-cardio-eff .cardio-eff{height:34px;padding:0 14px 0 12px;font-size:var(--fs-subhead)}
@media (prefers-reduced-motion:reduce){.cardio-eff{transition:none}}
.subrow{display:flex;align-items:center;gap:6px;padding-block:3px;padding-inline:32px 0}
/* A done set's drops and bursts are done with it (Discord, dark._.ninja): greyed like the row. */
.subrow.done>*{opacity:.6}
/* Under an L/R row the set number already sits outside the .side-rows box, so the indent that
   tucks a straight row's drops under its number would be paid twice — at 320 px both number
   fields of a per-side drop collapsed to 0 px (QA C3). The label starts under the badge instead. */
.setrow-side .side-rows .subrow{padding-inline-start:0}
.subrow .subn{font-size:var(--fs-caption2);color:var(--label-3);flex:none;width:46px}
/* the number outranks the buttons here as in the row above: room for "227.5" (a drop's weight)
   or "100" (the second mini is always reps) at 13 px, and the buttons shrink to 16 px first */
.subrow .stp.mini{flex:1;--num:38px;min-width:calc(var(--num) + 32px)}
.subrow .stp.mini+.stp.mini{--num:28px}
.subrow .stp.mini button{width:26px;height:30px;flex:0 1 auto;min-width:16px}
.subrow .stp.mini .val{min-width:var(--num)}
.subrow .stp.mini .num{font-size:var(--fs-footnote);min-height:30px}
.subrow .iconbtn{width:26px;height:26px;font-size:var(--fs-caption2);flex:none}
/* A cardio row with the incline is three steppers too, and at 320 px it pushed the tick past the
   card's edge. Below 360 px the incline gives up its −/+ like the effort column does: the number
   stays and takes a typed grade. */
@media (max-width:359px){
  .setrow .stp.inc:not(.plain)>button{display:none}
  .setrow .stp.inc,.sethead .inc-sp{--btn-floor:0px}
}
/* label 46, two minis at their floors 70 + 60, the ✕ and three gaps: 252 px with the indent — the
   whole row at 320 px. The label starts under the number circle's inner edge there instead. */
@media (max-width:359px){
  .subrow,.plateline{padding-inline-start:24px}
}
/* Plate line under a set row (Workout.jsx loadLine): the stack for this row's weight, what is
   missing from the inventory, and what to strip/add from the row above. */
.plateline{display:flex;align-items:center;gap:6px;padding-block:0 5px;padding-inline:32px 0;font-size:var(--fs-caption);color:var(--label-2);line-height:1.3}
.plateline .icn{font-size:var(--fs-caption);flex:none;opacity:.8}
.plateline .short{color:var(--orange)}
.plateline .moves{margin-inline-start:auto;color:var(--label-3);font-variant-numeric:tabular-nums;white-space:nowrap}
/* The number is the set's menu (drop / burst / remove); a 24px circle needs a finger-sized hit area. */
.setrow .n::before{content:'';position:absolute;inset:-10px}
/* A set taken to failure: a small "F" on the number's corner, in the colour the effort scale
   gives "nothing left" (effort.js EFFORT_BANDS). */
.setrow .n .failmark,.setrow-side>.n .failmark{position:absolute;top:-5px;inset-inline-end:-6px;min-width:13px;height:13px;padding:0 2px;border-radius:7px;background:var(--purple);color:#fff;font-size:.5625rem;font-weight:700;line-height:13px;text-align:center;pointer-events:none}
/* Set vs last time (#907): a small arrow on the set's number, the bottom corner (the failure "F"
   has the top one). A raised chip with a hairline (P11), so it reads over a ticked number's
   green; the glyph in the status inks, never the bare system colours (1.4.5 features pass). */
.setrow .n .settrend,.setrow-side>.n .settrend{position:absolute;bottom:-6px;inset-inline-end:-7px;min-width:15px;height:15px;padding:0 2px;border-radius:8px;
  background:var(--surface-raised);box-shadow:0 0 0 1px var(--raised-line);font-size:var(--fs-caption2);font-weight:700;line-height:15px;text-align:center;pointer-events:none}
.settrend.inline{display:inline-block;margin-inline-start:3px;font-weight:700;font-size:.95em}
.settrend.up{color:var(--green-ink)}
.settrend.same{color:var(--label-2)}
.settrend.down{color:var(--orange-ink)}
/* A note on one set: a quiet row under the set, on the plate line's indent, that opens the note.
   32px tall with a hit area reaching into the gaps around it (44px); a row, so a press fills
   (P13). In History, a mark after the set and the note under the exercise. */
.setnote-line{position:relative;display:flex;align-items:center;gap:6px;width:100%;min-height:32px;margin:0 0 2px;padding-block:4px;padding-inline:32px 4px;border:0;border-radius:var(--r-sm);
  background:none;color:var(--label-2);font:inherit;font-size:var(--fs-caption);line-height:1.3;text-align:start;cursor:pointer;min-width:0;transition:background var(--fast)}
.setnote-line::before{content:'';position:absolute;inset:-6px 0}
.setnote-line:active{background:var(--press-fill)}
.setnote-line .icn{flex:none;font-size:var(--fs-caption);color:var(--gold-ink)}
.setnote-line span{overflow:hidden;text-overflow:ellipsis;white-space:nowrap;min-width:0}
@media (max-width:359px){.setnote-line{padding-inline-start:24px}}
.setnote-mark{display:inline-block;margin-inline-start:3px;font-size:var(--fs-caption2);color:var(--gold-ink);vertical-align:-1px}
/* Records on the set (lib/set-records.js, components/SetRecord.jsx). The trophy line arrives once,
   the moment the set is ticked: a short rise from just under full size, then it sits still. Rare
   enough to earn a little motion; reduced motion keeps only the fade. The hint before a set is
   quieter still, the same size and colour as the plan line. */
.setrec{display:flex;align-items:center;gap:6px;min-height:24px;margin:0 0 2px;padding-inline:32px 4px;
  font-size:var(--fs-caption);line-height:1.3;color:var(--label-2);animation:setrec-in var(--med) var(--ease) both}
.setrec .icn{flex:none;font-size:var(--fs-footnote);color:var(--gold-ink);animation:setrec-pop 360ms var(--ease) both}
.setrec b{color:var(--gold-ink);font-weight:600}
.setrec span{min-width:0}
.setrec-hint{display:flex;align-items:center;gap:6px;min-height:22px;margin:0 0 2px;padding-inline:32px 4px;font-size:var(--fs-caption);line-height:1.3;color:var(--label-2)}
.setrec-hint .icn{flex:none;font-size:var(--fs-caption);opacity:.8}
.setrec-mark{display:inline-block;margin-inline-start:3px;font-size:var(--fs-caption);color:var(--gold-ink);vertical-align:-1px}
@keyframes setrec-in{from{opacity:0;transform:translateY(-3px)}to{opacity:1;transform:none}}
@keyframes setrec-pop{0%{transform:scale(.8);opacity:0}60%{transform:scale(1.12);opacity:1}100%{transform:scale(1)}}
@media (max-width:359px){.setrec,.setrec-hint{padding-inline-start:24px}}
@media (prefers-reduced-motion:reduce){.setrec,.setrec .icn{animation:fade-only var(--fast) ease both}}
@keyframes fade-only{from{opacity:0}to{opacity:1}}
.setnote-hist{margin-top:3px;display:flex;gap:4px;align-items:baseline}
.setnote-hist .icn{flex:none;font-size:var(--fs-caption2);color:var(--gold-ink);transform:translateY(1px)}
/* No +/- buttons: the number field takes the whole cell and is the tap target. */
.stp.plain{grid-template-columns:1fr}
.stp.plain .val{width:100%}
.stp.plain .num{width:100%;text-align:center}
/* --- menu sheet (the workout's "more" menus) --- */
.menu-list .menu-item{min-height:52px;padding:8px 12px}
.menu-list .menu-item .lrow-i{width:32px;height:32px;font-size:var(--fs-callout);background:var(--surface-2);color:var(--label)}
.menu-list .menu-item.danger .tt,.menu-list .menu-item.danger .lrow-i{color:var(--red)}
.menu-list .menu-item.disabled{opacity:.4;pointer-events:none}
.menu-on{color:transparent;font-size:var(--fs-callout);flex:none}
.menu-on.is-on{color:var(--acc-ink)}
/* A grouped menu (menuSheet's `sections`): groups sit apart, each with a small header, so a long
   list reads as four short ones. */
.menu-group.grouped+.menu-group.grouped{margin-top:14px}
.menu-group.grouped .menu-list{gap:0;background:var(--surface);border-radius:var(--r-card);overflow:hidden}
.menu-group.grouped .menu-item{border-radius:0;position:relative}
.menu-group.grouped .menu-item+.menu-item::before{
  content:'';position:absolute;top:0;inset-inline-start:56px;inset-inline-end:0;height:var(--hair);background:var(--sep-op);
}
.menu-sec{font-size:var(--fs-footnote);font-weight:600;color:var(--label-2);padding:0 6px 6px;letter-spacing:.005em}
.menu-list .menu-item.accent .lrow-i{background:var(--acc);color:var(--on-acc)}
.menu-chev{color:var(--label-3);font-size:.875rem;flex:none}
[dir="rtl"] .menu-chev{transform:scaleX(-1)}
/* The "More" fold: its sub lists what is inside on one line, cut with an ellipsis. */
.menu-list .menu-more .grow{min-width:0}
.menu-list .menu-more .ss{white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
[dir="rtl"] .menu-more .menu-chev{transform:none}
.setextra{display:flex;flex-wrap:wrap;gap:6px;margin:2px 0 8px 32px}
.setextra .chip.add{display:inline-flex;align-items:center;gap:4px;color:var(--acc-ink)}
.setextra .chip.add svg{width:13px;height:13px}
.setextra .chip.add:disabled{opacity:.35}
/* why the next target is what it is (issue #17) */
.progline{
  width:100%;display:flex;align-items:flex-start;gap:7px;margin:6px 0 2px;padding:0;
  text-align: start;font-size:var(--fs-footnote);line-height:1.38;color:var(--acc-ink);
}
.progline.warn{color:var(--gold-ink)}
.progline svg{flex:none;margin-top:2px}
/* Programmes (#159, views/Programmes.jsx): the running one on Home, in Plan and on its own screen.
   Every row keeps to one line on a 320px phone: the name gives way, the chip never does. */
.prog-chip{max-width:100%;margin:0 0 8px;color:var(--acc-ink)}
.prog-chip span{overflow:hidden;text-overflow:ellipsis}
.prog-strip{width:100%;display:flex;align-items:center;gap:8px;margin:0 0 12px;padding:10px 12px;
  border-radius:12px;background:var(--surface);color:var(--label);text-align:start;font-size:var(--fs-subhead)}
.prog-strip .grow{flex:1;min-width:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.prog-strip .tag{flex:none}
.prog-strip svg{flex:none;color:var(--acc-ink)}
.prog-run{margin-bottom:16px}
.prog-run .prog-name{font-weight:500;font-size:var(--fs-body);line-height:1.25;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.prog-run .tag{flex:none;white-space:nowrap}
.prog-bar{height:4px;border-radius:2px;background:var(--surface-3);margin-top:10px;overflow:hidden}
.prog-bar span{display:block;height:100%;background:var(--acc);border-radius:2px}
.prog-actions{display:flex;flex-wrap:wrap;gap:8px;margin-top:10px}
.prog-actions.col{flex-direction:column;margin-top:16px}
.prog-lift .lrow-t{font-size:var(--fs-subhead)}
.prog-pct{flex:none;display:flex;align-items:baseline;gap:3px;background:var(--surface-2);border-radius:10px;padding:0 10px}
.prog-pct .num{width:4ch;min-height:40px;text-align:end;background:none;border:none;outline:none;font-size:var(--fs-body);font-weight:500}
.prog-pct i{font-style:normal;font-size:var(--fs-footnote);color:var(--label-2)}
.lrow.prog-now .lrow-t{color:var(--acc-ink);font-weight:600}
.prog-weeks .stp{flex:none;width:136px}
/* "Last time" / "Best set" under the plan line (#173): a button that switches between the two,
   looking like the plain line it replaced, with a small icon to say it can be tapped. */
.refline{width:100%;display:flex;align-items:flex-start;gap:6px;margin-bottom:4px;padding:0;text-align:start}
/* The plan and the last time are what you read between sets, so they sit in the secondary grey, not
   the tertiary one (2.5:1, which the gym's light washed out). .dim stays on them for the markup. */
.planline.dim,.refline.dim{color:var(--label-2)}
.refline svg{flex:none;margin-top:2px;font-size:var(--fs-caption)}
/* an exercise kept out of progression for this session, with its undo */
.noprog{display:flex;align-items:center;gap:7px;margin:0 0 6px;font-size:var(--fs-footnote);line-height:1.38;color:var(--orange)}
.noprog svg{flex:none}
.noprog .chip{margin-inline-start:auto;padding:3px 11px;font-size:var(--fs-footnote);color:var(--orange);background:rgba(255,159,10,0.14);background:color-mix(in srgb,var(--orange) 14%,transparent)}

/* start a timed set (issue #16) — sits where you'd otherwise reach for the checkbox */
.setrow .setgo{
  width:30px;height:30px;border-radius:50%;flex:none;
  display:flex;align-items:center;justify-content:center;
  background:var(--surface-2);color:var(--acc-ink);font-size:.875rem;
  transition:background var(--fast),opacity var(--fast);
}
.setrow .setgo{position:relative}
.setrow .setgo::before{content:'';position:absolute;inset:-7px -3px}   /* 30px look, 44px tall; narrower sideways so it stays off the stepper and the tick */
.setrow .setgo:disabled{opacity:.3;cursor:default}
.setrow .setgo:not(:disabled):active{background:var(--surface-3)}
/* exercise-config sheet: three steppers side by side on narrow phones */
.cfgrow{gap:8px}
.cfgrow>div{flex:1;min-width:0}
.cfgrow .stp button{width:min(30px, calc(30px / var(--text-k, 1)))}
/* Settings → Text size at Larger and Largest: three steppers abreast left the number 31px at
   360, "108" read "10" (Tools → Load for reps at an RPE, full QA 146). Like the set row, the
   number stops growing past Large and the buttons give back what the bigger text took. */
.cfgrow .stp .num{font-size:min(var(--fs-body), calc(17px * 1.12))}
.cfgrow .stp-l{white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
/* The double-progression row holds four (Step / Reps from / Reps up to / Deload 1RM). Each stepper
   already spends 64px on its two buttons, so four abreast left the input 1px at 320 and 13px at
   368 — "1.25" showed as "1.2", "90" as "9(". Below 480px the row wraps into two pairs instead;
   from there up four abreast still leaves the input 40px or more. The basis is half the row minus
   half the gap, so each line takes exactly two. */
@media (max-width:479px){
  .cfgrow.cfgrow-4{flex-wrap:wrap}
  .cfgrow.cfgrow-4>div{flex-basis:calc(50% - 4px)}
}
/* Three abreast at 320 (Sets / Reps / Weight) left the weight 25px: "72.5" read "72." (night QA
   146). Narrower buttons below 360px give it back 16px; they stay 44px tall, the tap target. */
@media (max-width:359px){.cfgrow:not(.cfgrow-4) .stp button{width:min(22px, calc(30px / var(--text-k, 1)))}}

/* --- rest timer --- */
/* One row: the clock (a button, tap to set the time left), then the controls; the progress is a
   thin line along the top edge, so it takes no width from them. On the workout screen, which has
   no tab bar (body.no-tabbar, App.jsx), the bar is docked to the bottom edge; anywhere else it
   sits just above the tab bar. */
#timer{
  position:fixed;inset-inline-start:12px;inset-inline-end:12px;bottom:calc(88px + var(--sab));z-index:60;
  /* nearly opaque: the set rows underneath were reading through the old 82% and made the
     clock hard to pick out mid-set. The blur stays, so it still sits above the page. */
  background:var(--surface-raised);background:color-mix(in srgb,var(--surface-raised) 97%,transparent);
  -webkit-backdrop-filter:saturate(180%) blur(10px);backdrop-filter:saturate(180%) blur(10px);
  border-radius:var(--r-lg);padding:12px 12px 10px;overflow:hidden;
  display:flex;align-items:center;gap:10px;
  box-shadow:inset 0 0 0 var(--hair) var(--raised-line),0 12px 34px -8px rgba(0,0,0,.55);
  animation:slideup var(--med) var(--ease);
}
@keyframes slideup{from{transform:translateY(16px);opacity:0}to{transform:none;opacity:1}}
#timer .bar{position:absolute;top:0;inset-inline-start:0;inset-inline-end:0;height:3px;background:var(--surface-3)}
#timer .bar i{display:block;height:100%;background:var(--acc);transform-origin:left center;transition:transform 1s linear;will-change:transform}
[dir="rtl"] #timer .bar i{transform-origin:right center}
/* The clock is what the bar is for, so it never gives up width: the buttons do (Skip is the one that
   gives: in a long language on a narrow phone it becomes an icon, RestTimer.jsx useSkipFits). The label under the
   clock fills the clock's width but does not widen it. */
#timer .tclock{flex:none;min-width:0;display:flex;flex-direction:column;align-items:flex-start;text-align:start;padding:2px 0}
#timer .t{font-size:1.75rem;font-weight:600;line-height:1.1;letter-spacing:-.026em;font-variant-numeric:tabular-nums;white-space:nowrap}
/* The rest clock is as wide as the wider of its two faces, the time and Ready: the face not
   showing sits in a hidden zero-height line (data-alt), so turning Ready does not move the
   buttons beside it. */
#timer.rest .t{display:flex;flex-direction:column}
#timer.rest .t::after{content:attr(data-alt);height:0;overflow:hidden;visibility:hidden}
#timer .lbl{
  font-size:var(--fs-caption);color:var(--label-2);width:0;min-width:100%;margin-top:1px;
  display:inline-flex;align-items:center;gap:3px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;
}
#timer .lbl .icn{font-size:.625rem;flex:none;opacity:.8}
#timer .acts{display:flex;align-items:center;justify-content:flex-end;gap:6px;flex:1 1 auto;min-width:0}
#timer .acts .btn{padding-top:11px;padding-bottom:11px}   /* sweaty hands, mid-set */
#timer .acts .adj{padding-inline:9px;gap:2px}
#timer .acts .btn.plain{background:var(--surface-2);color:var(--label)}
#timer .acts .btn.plain:active{background:var(--surface-3)}
#timer .acts .btn{flex:none}
#timer .acts .skip{min-width:min(70px,100%);flex:0 1 auto}
#timer .acts .skip > span{display:grid;min-width:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
/* Skip and Dismiss stacked in one cell, the one not in use hidden, so the button keeps one width
   between counting and Ready; so does the pause slot, kept invisible once the rest is over. */
#timer .acts .skip > span > span{grid-area:1/1;min-width:0;overflow:hidden;text-overflow:ellipsis}
#timer .acts .skip .off,#timer .acts .pause-slot{visibility:hidden}
/* Hidden copies of both labels, at their natural width, that RestTimer measures to decide
   whether Skip shows its label or only its icon (skip-forward, or × once Ready). */
#timer .acts .skip{position:relative}
#timer .acts .skip > .skip-probe{position:absolute;inset-inline-start:0;top:0;visibility:hidden;pointer-events:none;display:block;overflow:visible;width:max-content}
#timer .acts .skip > .skip-probe > span{display:block;width:max-content;white-space:nowrap}
#timer .acts .skip.icon-only{min-width:0}
/* A paused rest reads as held: the clock and the bar step back until it runs again. */
#timer.rest.paused .t,#timer.rest.paused .bar{opacity:.5}
/* work timer (issue #16): the same bar doing the opposite job — outlined and tinted so a
   glance tells "you are holding this" apart from "you are recovering". */
#timer.working{box-shadow:inset 0 0 0 var(--hair) var(--acc),0 12px 34px -8px rgba(0,0,0,.55)}
#timer.working .t{color:var(--acc-ink)}
/* The label is the exercise name, handed in already cased (exerciseNameText): a capitalize here
   would title-case German's own casing too. */
#timer.working .lbl{display:block}
/* A hold's label is the exercise name, so there the clock side takes the room and its two
   buttons keep theirs; the time itself still never shrinks (the label adds no minimum). */
#timer.working .tclock{flex:1 1 0;min-width:auto}
#timer.working .acts{flex:none}
/* Docked on the workout screen: edge to edge, flush with the bottom, the home indicator's inset
   inside it. */
body.no-tabbar #timer{
  inset-inline-start:0;inset-inline-end:0;bottom:0;
  border-radius:var(--r-xl) var(--r-xl) 0 0;padding:14px 14px calc(10px + var(--sab));
  box-shadow:inset 0 var(--hair) 0 var(--raised-line),0 -10px 30px -14px rgba(0,0,0,.55);
}
body.no-tabbar #timer.working{box-shadow:inset 0 var(--hair) 0 var(--acc),0 -10px 30px -14px rgba(0,0,0,.55)}
@media (max-width:399px){
  #timer .acts{gap:4px}
  #timer .acts .adj{padding-inline:6px;gap:1px}
  #timer .acts .pause,#timer .acts .pause-slot{padding-inline:10px}
  #timer .acts .skip{padding-inline:10px}
}
@media (max-width:359px){
  body.no-tabbar #timer,#timer{padding-inline:10px}
  #timer .t{font-size:1.5625rem}
  #timer .acts .skip{min-width:0}
}
/* Timed holds that run themselves (lib/auto-holds.js): the chain's controls are a second row
   under the clock (RestTimer.jsx AutoRow), three equal buttons a thumb finds mid-plank. Labels
   give way before the buttons do, so a long language on a 320 px phone still gets three targets. */
#timer.auto{flex-wrap:wrap;row-gap:10px}
#timer .autorow{flex:1 0 100%;display:flex;gap:6px;min-width:0}
#timer .autorow .btn{flex:1 1 0;min-width:0;min-height:44px;background:var(--surface-2);color:var(--label)}
#timer .autorow .btn:active{background:var(--surface-3)}
#timer .autorow .btn > span{min-width:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
#timer .autorow.next{align-items:center}
#timer .autorow.next .up{flex:1 1 auto;min-width:0;font-size:var(--fs-footnote);color:var(--label-2);overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
#timer .autorow.next .btn{flex:none}
/* The count-in: a big number in the accent, which pops on each second (still under reduced motion). */
#timer.countin{box-shadow:inset 0 0 0 var(--hair) var(--acc),0 12px 34px -8px rgba(0,0,0,.55)}
body.no-tabbar #timer.countin{box-shadow:inset 0 var(--hair) 0 var(--acc),0 -10px 30px -14px rgba(0,0,0,.55)}
#timer.countin .tclock{flex:1 1 0;min-width:0}
#timer.countin .t{font-size:2.5rem;color:var(--acc-ink);animation:countpop .35s var(--ease)}
#timer.countin .lbl{display:block}
#timer.countin.paused .t,#timer.countin.paused .bar,#timer.working.paused .t,#timer.working.paused .bar{opacity:.5}
#timer.countin.paused .t{animation:none}
@keyframes countpop{from{transform:scale(1.25)}to{transform:none}}
@media (max-width:359px){
  #timer .autorow{gap:4px}
  #timer .autorow .btn{padding-inline:6px;gap:3px}
  #timer.countin .t{font-size:2.125rem}
}

/* ---------------------------------------------------------------- modal -- */
#modal-root{position:fixed;inset:0;z-index:100;display:none}
#modal-root.open{display:block}
/* The sheet takes the focus when it opens (Modals.jsx); it is not a control, so no ring around it. */
.sheet:focus-visible,.center:focus-visible{outline:none}
.mback{
  position:absolute;inset:0;background:rgba(0,0,0,.4);
  -webkit-backdrop-filter:blur(2px);backdrop-filter:blur(2px);
  touch-action:none;overscroll-behavior:none;
}
.sheet{
  position:absolute;inset-inline-start:0;inset-inline-end:0;bottom:0;background:var(--bg-el);
  border-radius:var(--r-xl) var(--r-xl) 0 0;
  padding:8px 18px calc(20px + var(--sab));
  /* A tall sheet stops short of the status bar / Dynamic Island: every cap carries the top
     safe-area inset, which the layout viewport does not (viewport-fit=cover). */
  max-height:90vh;max-height:min(90vh,calc(100dvh - var(--sat) - 8px - var(--native-kb,0px)));
  /* overflow-y:auto alone makes overflow-x auto as well, so one child wider than the sheet (the
     iOS 27 date input, #809) turned into a sideways scrollbar. A sheet only ever scrolls down. */
  overflow-y:auto;overflow-x:hidden;scroll-padding-bottom:calc(20px + var(--sab));
  animation:sheetup .34s var(--ease);
  overscroll-behavior:contain;touch-action:pan-y;will-change:transform;
}
/* A sheet with a field (.picker-search) or marked .kb-lift (the connect sheet) stands on the
   keyboard instead of letting the system scroll the pinned page to reach the field: see
   lib/use-sheet-keyboard.js for the two variables. */
.sheet:has(.picker-search),.sheet:has(.kb-lift){
  bottom:max(var(--picker-keyboard-bottom,0px),var(--native-kb,0px));
  /* with the keyboard up the sheet is capped by the visual viewport — which still starts
     under the notch, hence the inset here too */
  max-height:min(90vh,calc(100dvh - var(--sat) - 8px - var(--native-kb,0px)),calc(var(--picker-visual-height,100vh) - var(--sat) - 8px));
}
/* Android 15: the window is not resized for the soft keyboard, the app passes the height it
   covers as --native-kb instead (MainActivity.keyboardScript, lib/native-keyboard.js). Every
   sheet stands on the keyboard, and its foot drops the navigation-bar inset, which the keyboard
   already covers. Older Android versions resize the window and never set the variable. */
:root[data-native-kb] .sheet{
  bottom:max(var(--picker-keyboard-bottom,0px),var(--native-kb,0px));
  padding-bottom:20px;scroll-padding-bottom:20px;
}
:root[data-theme="light"] .sheet{background:var(--bg)}
@keyframes sheetup{from{transform:translateY(100%)}to{transform:none}}
.sheet .grab{width:36px;height:5px;border-radius:99px;background:var(--label-4);margin:6px auto 14px}
.sheet h3{font-size:var(--fs-title3);font-weight:600;letter-spacing:-.021em;margin-bottom:14px}
.picker-search{
  position:sticky;top:0;z-index:2;margin-bottom:0;padding-bottom:10px;
  background:var(--bg-el);
}
:root[data-theme="light"] .picker-search{background:var(--bg)}
/* The swap picker's way to the Coach (#1003): full width above the lists, the accent on its icon. */
.picker-coach{width:100%;margin:0 0 10px}
.picker-coach .icn{color:var(--acc-ink)}
/* Per gym (#988): the brand field under its label, full width inside the grouped row. */
.gym-brand-row .lrow-m{gap:6px}
.gym-brand-row .field{width:100%;background:var(--surface-3)}
.gym-brand-row{padding-block:12px}
/* The Backups sheet's one-tap suggestions (#1003): a row's breathing room, the kit line capitalised. */
.backup-suggest{padding-block:10px}
.backup-suggest .lrow-s::first-letter{text-transform:uppercase}
.center{
  position:absolute;left:50%;top:50%;transform:translate(-50%,-50%);
  width:min(84vw,300px);background:var(--surface-raised);border-radius:var(--r-lg);padding:20px;
  max-height:calc(100dvh - 2*var(--sat) - 24px);overflow-y:auto;
  box-shadow:inset 0 0 0 var(--hair) var(--raised-line),0 20px 60px -12px rgba(0,0,0,.5);
  animation:pop .28s var(--ease);
}
:root[data-theme="light"] .center{background:#fff}
/* a dialog with real content in it (the workout summary) takes the width of the phone */
.center.wide{width:min(94vw,440px);padding:18px}
.fin-x{position:sticky;top:0;z-index:2;height:0;display:flex;justify-content:flex-end}
.fin-x .iconbtn{margin:-6px -6px 0 0}
/* a dialog with a field centres in what the Android 15 keyboard leaves */
:root[data-native-kb] .center{
  top:calc((100% - var(--native-kb)) / 2);
  max-height:calc(100dvh - var(--native-kb) - 2*var(--sat) - 24px);
}
@keyframes pop{from{transform:translate(-50%,-50%) scale(.94);opacity:0}to{transform:translate(-50%,-50%) scale(1);opacity:1}}

/* --- RIR/RPE conversion table (effort help sheet) ---
   The two scales only click when you see them side by side, so the numbers get fixed-width
   tabular columns you can read straight down, and the words take whatever is left. Built out
   of the same grouped-list parts as the rest of the app (surface fill, inset hairlines) rather
   than a real <table>, so it inherits the card look and wraps properly on a narrow phone. */
.efftbl{background:var(--surface);border-radius:var(--r-lg);overflow:hidden;margin:14px 0 12px}
.efftbl .r{display:flex;align-items:center;gap:10px;padding:10px 14px;position:relative}
.efftbl .r+.r::before{
  content:'';position:absolute;inset-inline-start:14px;inset-inline-end:0;top:0;height:var(--hair);background:var(--sep);
}
.efftbl .n{
  width:36px;flex:none;text-align:center;font-size:var(--fs-body);font-weight:600;
  letter-spacing:-.02em;font-variant-numeric:tabular-nums;
}
.efftbl .f{flex:1;min-width:0;font-size:var(--fs-subhead);color:var(--label-2);line-height:1.3}
/* the header names the columns without competing with them */
.efftbl .hd{background:var(--surface-2);padding-top:8px;padding-bottom:8px}
.efftbl .hd .n,.efftbl .hd .f{
  font-size:var(--fs-caption2);font-weight:600;letter-spacing:.05em;text-transform:uppercase;
  color:var(--label-3);
}
/* the row a working set usually lands on — the anchor the others are read against */
.efftbl .r.on{background:var(--acc-soft)}
.efftbl .r.on .n{color:var(--acc-ink)}
.efftbl .r.on .f{color:var(--label)}

/* --- glyph picker (replaces the emoji grid) --- */
.glyph-grid{display:grid;grid-template-columns:repeat(5,1fr);gap:9px}
.glyph-cell{
  aspect-ratio:1;border-radius:13px;background:var(--surface);
  display:flex;align-items:center;justify-content:center;font-size:1.5rem;
  color:var(--label);transition:background var(--fast),color var(--fast),transform var(--fast);
}
.glyph-cell:active{transform:scale(var(--press-scale-sm))}
.glyph-cell.on{background:var(--acc);color:var(--on-acc)}
/* Settings → Icons → Streak flame / freeze (components/StreakIconPicker.jsx). Each icon cell is
   drawn in the colour it will have, so the grid previews the tint too; the picked one gets a ring
   in that colour rather than the accent fill, which would hide it. */
.sip-val{display:inline-flex;font-size:var(--fs-title3);color:var(--frost)}
.sip-val .frz-g .icn{--icon-stroke:2}
.sip-preview{display:grid;gap:10px;padding:14px;border-radius:var(--r-lg);background:var(--surface)}
.sip-p-line{display:flex;align-items:center;gap:8px;font-size:var(--fs-callout)}
.sip-p-line .flame{font-size:var(--fs-title2)}
.sip-p-line .streak-freezes{margin-inline-start:auto;font-size:var(--fs-caption)}
.sip-p-week{display:grid;grid-template-columns:repeat(7,1fr) 26px;gap:5px}
.sip-p-week .cal-d{aspect-ratio:1;font-size:var(--fs-footnote);color:var(--label-2)}
.sip-p-week .cal-wk{font-size:var(--fs-subhead);cursor:default}
.sip-cap{margin:8px 2px 0}
.sip-h{margin:18px 2px 8px}
.sip-cell{color:var(--sip-c,var(--label))}
.sip-cell .icn{--icon-stroke:2}
:root[data-theme="light"] .sip-cell{color:var(--sip-cl,var(--label))}
.sip-cell.on{background:var(--surface-2);color:var(--sip-c,var(--label));box-shadow:inset 0 0 0 2px var(--sip-c,var(--acc))}
.sip-emoji{display:grid;grid-template-columns:repeat(8,1fr);gap:6px;margin-bottom:10px}
.sip-e{font-size:var(--fs-title2);border-radius:11px}
.sip-e.on{box-shadow:inset 0 0 0 2px var(--acc)}
.sip-bad{margin-top:6px;color:var(--red-ink)}

/* --- machine cards (#923, components/MachinePicker.jsx) ---
   One card per kind of machine: an equipment icon, the name and how many exercises it opens.
   Picked is said twice, by the fill and by the check, never by colour alone. */
.mk-gh{display:flex;align-items:center;gap:4px;margin:18px 0 8px}
.mk-gh h4.sec{flex:1;margin:0}
.mk-gb{padding:6px 10px;border-radius:var(--r-sm);font-size:var(--fs-footnote);color:var(--acc-ink);position:relative}
.mk-gb::before{content:'';position:absolute;inset:-6px -2px}
.mk-gb:disabled{color:var(--label-3)}
.mk-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(150px,1fr));gap:8px}
.mk-card{
  display:flex;align-items:center;gap:10px;min-height:60px;padding:10px 10px 10px 12px;text-align:start;
  border-radius:var(--r-card);background:var(--surface);color:var(--label);
  transition:background var(--fast),color var(--fast),transform var(--fast) var(--ease);
}
.mk-card:active{transform:scale(var(--press-scale-sm))}
.mk-card:focus-visible{outline:2px solid var(--acc);outline-offset:2px}
.mk-ic{flex:none;width:32px;height:32px;border-radius:50%;display:flex;align-items:center;justify-content:center;
  background:var(--surface-2);color:var(--label-2);font-size:1.125rem;transition:background var(--fast),color var(--fast)}
.mk-tx{flex:1;min-width:0;display:flex;flex-direction:column;gap:2px}
.mk-n{font-size:var(--fs-subhead);font-weight:500;line-height:1.25;overflow-wrap:anywhere}
.mk-c{font-size:var(--fs-caption);color:var(--label-2)}
.mk-ck{flex:none;width:22px;height:22px;border-radius:50%;display:flex;align-items:center;justify-content:center;
  box-shadow:inset 0 0 0 1.5px var(--label-4);font-size:.875rem}
.mk-card.on{background:var(--acc-soft)}
.mk-card.on .mk-ic{background:var(--acc-soft);color:var(--acc-ink)}
.mk-card.on .mk-ck{background:var(--acc);color:var(--on-acc);box-shadow:none}
.mk-foot{position:sticky;bottom:0;padding:12px 0 4px;margin-top:12px;background:var(--bg-el)}
:root[data-theme="light"] .mk-foot{background:var(--bg)}
.iconbtn.mk-not{color:var(--label-3);padding:8px;margin:-8px 0}
.iconbtn.mk-not:active{color:var(--label)}
/* In the card view it sits on the picture, under the quick action (or in its place in the Library). */
.ex-grid .item>.mk-not{position:absolute;top:54px;inset-inline-end:14px;width:32px;height:32px;margin:0;padding:7px;border-radius:50%;background:var(--surface);color:var(--label-2)}
@media (prefers-reduced-motion:reduce){.mk-card,.mk-ic{transition:none}.mk-card:active{transform:none}}

/* --- big weight readout --- */
.bwstep{display:flex;align-items:center;justify-content:center;gap:18px;margin:14px 0 6px}
.bw-pm{
  width:46px;height:46px;border-radius:50%;background:var(--surface);flex:none;
  color:var(--label);display:flex;align-items:center;justify-content:center;font-size:1.1875rem;
  transition:background var(--fast),transform var(--fast);--icon-stroke:2.2;
}
.bw-pm:active{transform:scale(var(--press-scale-sm))}
.bw-read{
  font-size:3.25rem;font-weight:600;letter-spacing:-.035em;min-width:158px;text-align:center;
  font-variant-numeric:tabular-nums;line-height:1;
}
.bw-read .u{font-size:1.1875rem;color:var(--label-2);font-weight:400;letter-spacing:-.01em}
.bw-read .num{
  display:inline-block;vertical-align:baseline;background:none;border:none;outline:none;
  padding:0;margin:0;color:inherit;font:inherit;letter-spacing:inherit;
  font-variant-numeric:tabular-nums;text-align:center;cursor:text;
  -moz-appearance:textfield;appearance:textfield;
}

/* --------------------------------------------------------------- charts -- */
.chart{width:100%;overflow:hidden}
.chart svg{display:block;width:100%;height:auto}
.chart-i{position:relative;touch-action:pan-y}
/* left/top are written by LineChart after measuring the label, so it can never be
   pushed under the `.chart` clip at either edge — hence no offset here. */
.ctip{
  position:absolute;left:0;top:0;background:var(--surface-raised);
  border-radius:8px;padding:4px 10px;font-size:var(--fs-caption);font-weight:500;white-space:nowrap;
  max-width:calc(100% - 8px);overflow:hidden;text-overflow:ellipsis;
  pointer-events:none;box-shadow:inset 0 0 0 var(--hair) var(--raised-line),0 6px 18px -4px rgba(0,0,0,.4);
}

/* --- activity heatmap --- */
.hm-wrap{overflow-x:auto;-webkit-overflow-scrolling:touch;scrollbar-width:none;padding-bottom:2px}
.hm-wrap::-webkit-scrollbar{display:none}
.hm-months{display:flex;margin-inline-start:28px;margin-bottom:5px}
/* Month names and the legend are read, not decoration: --label-3 was 1.7:1 on a light card (QA 1.4.5). */
.hm-months span{flex:none;width:14px;font-size:var(--fs-caption2);color:var(--label-2);white-space:nowrap;overflow:visible}
.hm-body{display:flex}
.hm-days{display:flex;flex-direction:column;gap:3px;flex:none;width:28px}
.hm-days span{height:11px;font-size:.625rem;color:var(--label-2);line-height:11px}
.hm-grid{display:flex;gap:3px}
.hm-col{display:flex;flex-direction:column;gap:3px}
.hm-c{width:11px;height:11px;border-radius:3px;background:var(--surface-2);flex:none}
.hm-c.l1{background:linear-gradient(var(--acc-line),var(--acc-line)),var(--surface-2);background:color-mix(in srgb,var(--acc) 30%,var(--surface-2))}
.hm-c.l2{background:var(--acc);background:color-mix(in srgb,var(--acc) 55%,var(--surface-2))}
.hm-c.l3{background:var(--acc);background:color-mix(in srgb,var(--acc) 78%,var(--surface-2))}
.hm-c.l4{background:var(--acc)}
.hm-c.today{box-shadow:0 0 0 1.5px var(--acc)}
.hm-c.future{opacity:.3}
.hm-c.noted{box-shadow:inset 0 0 0 1.5px var(--indigo)}
.hm-legend{
  display:flex;align-items:center;gap:4px;justify-content:flex-end;margin-top:9px;
  font-size:var(--fs-caption2);color:var(--label-2);
}
.hm-legend .hm-c{width:10px;height:10px}

/* "Share as image" (#453): the card as it will be sent, at the sheet's width. The placeholder
   holds a portrait card's shape so nothing below it jumps when the picture lands. */
.share-card{margin:0 auto 14px;max-width:420px}
.share-card img{display:block;width:100%;max-height:56vh;object-fit:contain;border-radius:16px;box-shadow:0 6px 24px rgba(0,0,0,.28)}
.share-card-ph{aspect-ratio:4/5;max-height:56vh;margin:0 auto;border-radius:16px;background:var(--surface-2);display:flex;align-items:center;justify-content:center;text-align:center;padding:16px}
.share-card.share-story .share-card-ph{aspect-ratio:9/16;max-height:52vh}
.share-card.share-square .share-card-ph{aspect-ratio:1/1;max-height:52vh}
.share-card img{max-height:52vh}
.share-opts{display:flex;flex-wrap:wrap;gap:8px;margin-bottom:14px}
.share-opts .seg{flex:1 1 140px;min-width:0}
/* The workout share sheet (components/ShareWorkout.jsx, 1.4.5): the card is a live canvas, scaled
   to the sheet. A sticker sits on a checkerboard, the usual way to say "this part is see-through".
   With a photo behind it the canvas takes the finger (drag, pinch), so the sheet must not scroll. */
.sharew-stage{display:flex;justify-content:center;margin:0 auto 14px;max-width:420px}
.sharew-canvas{display:block;max-width:100%;max-height:52vh;width:auto;height:auto;border-radius:18px;
  box-shadow:0 10px 30px rgba(0,0,0,.30),0 0 0 .5px var(--sep);background:var(--surface-2)}
.sharew-stage.is-sticker .sharew-canvas{width:100%;max-height:40vh;object-fit:contain;
  background:repeating-conic-gradient(var(--surface-2) 0 25%,var(--surface) 0 50%) 0 0/20px 20px}
.sharew-stage.can-move .sharew-canvas{touch-action:none;cursor:grab}
.sharew-stage.can-move .sharew-canvas:active{cursor:grabbing}
.sharew-tpl{margin-bottom:10px}
.sharew-hint{margin:2px 2px 12px;text-wrap:pretty}
.sharew-photo{margin-bottom:4px}
.sharew-pick{display:flex;gap:8px;overflow-x:auto;padding:2px 2px 8px;scrollbar-width:none;overscroll-behavior-x:contain}
.sharew-pick::-webkit-scrollbar{display:none}
.sharew-thumb,.sharew-add{flex:none;width:72px;height:72px;border-radius:14px;overflow:hidden;background:var(--surface-2);
  transition:transform var(--fast) var(--ease),box-shadow var(--fast)}
.sharew-thumb:active,.sharew-add:active{transform:scale(var(--press-scale-card))}
.sharew-thumb .thumb{width:100%;height:100%;object-fit:cover;border-radius:0}
.sharew-thumb.on{box-shadow:0 0 0 3px var(--acc) inset}
.sharew-add{display:flex;flex-direction:column;align-items:center;justify-content:center;gap:4px;padding:6px;
  font-size:var(--fs-caption2);color:var(--label-2);line-height:1.15;text-align:center}
.sharew-add .icn{width:24px;height:24px;color:var(--acc-ink)}
.sharew-add:disabled,.sharew-thumb:disabled{opacity:.5}
.sharew-zoom{display:flex;align-items:center;gap:6px;margin:2px 0 0}
.sharew-zoom .sld{flex:1;min-width:0}
.sharew-zoom .btn{flex:none;width:44px;height:44px;padding:0;justify-content:center}
.sharew .share-opts{flex-direction:column}
.sharew .share-opts .seg{flex:none}
.sharew-h{margin:2px 2px 8px}
.sharew-actions{display:flex;gap:10px}
.sharew-actions .btn{flex:1;min-width:0;justify-content:center}
.sharew-colors{display:flex;flex-direction:column;gap:10px;margin:2px 0 14px}
.sharew-swatches{display:flex;flex-wrap:wrap;gap:8px;padding:2px 0 4px}
.sharew-swatches::-webkit-scrollbar{display:none}
.sharew-sw{flex:none;position:relative;display:inline-flex;align-items:center;gap:8px;min-height:36px;padding:0 12px 0 8px;border-radius:999px;
  background:var(--surface-2);color:var(--label-2);font-size:var(--fs-footnote);white-space:nowrap;
  transition:transform var(--fast) var(--ease),box-shadow var(--fast)}
.sharew-sw:active{transform:scale(var(--press-scale-sm))}
.sharew-sw.on{box-shadow:0 0 0 2px var(--acc) inset;color:var(--label);font-weight:500}
.sharew-dot{width:20px;height:20px;border-radius:50%;flex:none;box-shadow:0 0 0 1px var(--raised-line) inset;background:var(--surface-3)}
.sharew-dot.is-auto{background:linear-gradient(135deg,var(--label) 0 50%,var(--bg) 50% 100%)}
.sharew-dot.is-clear{background:repeating-conic-gradient(#8e8e93 0 25%,#d1d1d6 0 50%) 0 0/10px 10px}
.sharew-stage.is-clear .sharew-canvas{background:repeating-conic-gradient(var(--surface-2) 0 25%,var(--surface) 0 50%) 0 0/20px 20px}
.sharew-dot.is-custom:not([style]){background:conic-gradient(#ff453a,#ffd60a,#30d158,#64d2ff,#bf5af2,#ff453a)}
.sharew-cpick{position:absolute;inset:0;opacity:0;width:100%;height:100%;cursor:pointer;border:0;padding:0}
.sharew-fit{margin-top:-8px}
.sharew-fit.warn{color:var(--orange)}
.sharew-els .chip.cut{display:inline-flex;align-items:center;box-shadow:0 0 0 1px var(--orange) inset;color:var(--orange);gap:6px}
.sharew-els .chip.cut .icn{width:15px;height:15px}
.sharew-els,.folder-chips{display:flex;flex-wrap:wrap;gap:8px;margin-bottom:16px}
.folder-chips{margin-top:10px}
/* On reads as a quiet tint of the accent, off as plain and dimmed: eleven solid green pills
   shouted louder than the card they configure. */
.sharew-els .chip,.folder-chips .chip{background:var(--surface-2);color:var(--label-2);text-transform:none;min-height:36px}
.sharew-els .chip.on,.folder-chips .chip.on{background:var(--surface-3);background:color-mix(in srgb,var(--acc) 20%,transparent);color:var(--acc-ink);font-weight:500}
@media (prefers-reduced-motion:reduce){.sharew-thumb,.sharew-add{transition:none}}
/* The finish summary's way out and its Share, side by side right under the numbers. */
.fin-actions{display:flex;gap:10px}
.fin-actions .btn{width:auto;flex:none}
.fin-actions .btn:first-child{flex:1 1 auto;min-width:0}
/* --- muscle map --- */
/* Reuses the .hm-c level ramp above, so one accent scale means one thing app-wide. */
/* An untrained muscle is derived from the text colour rather than a fixed surface, so
   the body keeps the same contrast in both themes — pinned to --surface-2 it was all
   but invisible on a white card. */
.bodymap{
  display:flex;gap:6px;justify-content:center;align-items:flex-start;
  --bm-base:color-mix(in srgb,var(--label) 11%,var(--surface));
}
.bm-v{flex:1;min-width:0;height:auto;max-height:min(46vh,340px)}
.bm-ph{height:200px}                       /* holds the space while the geometry loads */
/* The thumbnail beside a routine's name (components/MiniBodyMap.jsx): front and back, row height. */
.bm-mini-wrap{flex:none;display:flex}
.bodymap.bm-mini{gap:2px;--bm-base:color-mix(in srgb,var(--label) 26%,var(--surface))}
.bodymap.bm-mini .bm-v{flex:none;height:46px;width:auto;max-height:none}
.bodymap.bm-mini .bm-ph{height:46px;width:44px}
.bodymap.bm-mini .bm-sil{fill:color-mix(in srgb,var(--label) 34%,var(--surface))}
.bodymap.bm-mini .bm-v path{stroke-width:3}
/* The live session's body (#670, components/SessionMuscles.jsx): at the end of the exercise
   chips, and no taller than their 37px row, so it moves nothing in any layout. */
.iconbtn.whdr-map{width:auto;height:32px;padding:0 2px;border-radius:10px}
.wchips-row{display:flex;align-items:center;gap:4px}
.wchips-row>.wchips{flex:1;min-width:0}
.whdr-map .bodymap.bm-mini{gap:1px}
.whdr-map .bodymap.bm-mini .bm-v{height:30px}
.whdr-map .bodymap.bm-mini .bm-ph{height:30px;width:29px}
/* Still to come is a whisper of the accent, so the worked muscles (l3, l4) stand out from it. */
.bm-session .bm-m.l1{fill:color-mix(in srgb,var(--acc) 20%,var(--bm-base))}
.sm-legend .hm-c.l1{background:linear-gradient(var(--acc-soft),var(--acc-soft)),var(--surface-2);background:color-mix(in srgb,var(--acc) 20%,var(--surface-2))}
.mrow .v.sess{min-width:64px;font-variant-numeric:tabular-nums;white-space:nowrap}
.sm-legend{justify-content:center;gap:6px;margin:10px 0 6px}
.sm-legend .hm-c:not(:first-child){margin-inline-start:8px}
.bm-sil{fill:color-mix(in srgb,var(--label) 18%,var(--surface))}
.bm-m{fill:var(--bm-base);transition:fill var(--med) var(--ease)}
.bm-m.l1{fill:color-mix(in srgb,var(--acc) 32%,var(--bm-base))}
.bm-m.l2{fill:color-mix(in srgb,var(--acc) 56%,var(--bm-base))}
.bm-m.l3{fill:color-mix(in srgb,var(--acc) 78%,var(--bm-base))}
.bm-m.l4{fill:var(--acc)}
/* Fatigue view: attention ramp - fatigued muscles highlighted (owner tweak 2026-08-06) */
.hm-fatigue .bm-m.l4{fill:var(--red)}
.hm-fatigue .bm-m.l3{fill:var(--orange)}
.hm-fatigue .bm-m.l2{fill:var(--yellow)}
.hm-fatigue .bm-m.l1{fill:color-mix(in srgb,var(--yellow) 32%,var(--bm-base))}
/* Safari before 16.2 (the iOS app goes back to 15.5) has no color-mix(). Most declarations that
   mix have a plain one in front of them for it (color-mix-fallback.test.js keeps it that way), but
   two kinds cannot: a custom property (the mixed one parses, then fails where it is used) and a
   fill or a color, whose plain twin the CSS minifier drops as a duplicate. Those get their
   stand-ins here, after the rules they stand in for; lib/accent.js sets the accent's tints exactly. */
@supports not (color: color-mix(in srgb, red 50%, blue)) {
  :root{--acc-soft:var(--label-4);--acc-line:var(--label-3)}
  .bodymap{--bm-base:var(--surface-2)}
  .bodymap.bm-mini{--bm-base:var(--surface-3)}
  .bodymap.bm-mini .bm-sil{fill:var(--surface-3)}
  .bm-session .bm-m.l1{fill:var(--acc-soft)}
  .bm-sil{fill:var(--surface-3)}
  .bm-m.l1{fill:var(--acc-line)}
  .bm-m.l2{fill:var(--acc)}
  .bm-m.l3{fill:var(--acc)}
  .hm-fatigue .bm-m.l1{fill:rgba(255,214,10,0.32)}
}
.hm-fatigue .hm-c.l4{background:var(--red)}
.hm-fatigue .hm-c.l3{background:var(--orange)}
.hm-fatigue .hm-c.l2{background:var(--yellow)}
/* Strength view: top band pops gold (owner tweak 2026-08-06) */
.hm-strength .bm-m.l4{fill:var(--yellow);filter:drop-shadow(0 0 1.5px var(--yellow))}
.hm-strength .hm-c.l4{background:var(--yellow)}

.bm-m.sel{stroke:var(--label);stroke-width:7}
.bodymap.tappable .bm-m{cursor:pointer}
.bodymap.tappable .bm-m:focus-visible{outline:none;stroke:var(--label);stroke-width:7;filter:drop-shadow(0 0 2px var(--surface))}
/* A hairline in the surface colour separates neighbouring muscles; the artwork has no
   outline path of its own, so without this the body reads as one flat blob. */
.bm-v path{stroke:var(--surface);stroke-width:2.5;stroke-linejoin:round}

.mrow{display:flex;align-items:center;gap:9px;padding:5px 0}
.mrow .nm{flex:1;min-width:0;font-size:.875rem;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.mrow .bar{width:74px;height:5px;border-radius:3px;background:var(--surface-2);flex:none;overflow:hidden}
.mrow .bar i{display:block;height:100%;background:var(--acc);border-radius:3px}
.mrow .v{font-size:var(--fs-caption);color:var(--label-2);min-width:52px;text-align: end;flex:none}
/* The Week view's "done/planned · %" (#573): wider than a set count, and as wide on every row, so
   the bars line up the way they do in 30d, 90d and All. coach.css has a `.cmp` of its own (the
   Coach's comparison rows) with a rule line and padding, loaded on every page: reset both here. */
.mrow .v.cmp{min-width:92px;font-variant-numeric:tabular-nums;white-space:nowrap;border-top:none;padding:0}
/* Selected-muscle fatigue detail: the legend's three bands as one bar, the value above
   its marker, the 0–100% endpoints under it and each zone named beneath itself. Ready is
   the map's unshaded base, so the left zone stays neutral; margins leave room for the
   value bubble above the bar. */
.fname{font-size:.875rem;padding:5px 0 0}
.fbarwrap{position:relative;height:8px;margin-top:20px}
.fbar{position:relative;display:flex;height:8px;border-radius:4px;overflow:hidden;background:var(--surface-2)}
.fbar .zone{height:100%}
.fbar .zone.ready{width:25%;background:var(--surface-3);background:color-mix(in srgb,var(--label) 14%,var(--surface-2))}
.fbar .zone.recovering{width:25%;background:var(--yellow)}
.fbar .zone.fatigued{width:50%;background:var(--red)}
.fbarwrap .knob{position:absolute;top:-3px;bottom:-3px;width:3px;border-radius:2px;background:var(--label);box-shadow:0 0 0 1.5px var(--surface);pointer-events:none}
.fbarwrap .fval{position:absolute;bottom:100%;margin-bottom:3px;transform:translateX(-50%);font-size:var(--fs-caption2);font-weight:600;color:var(--label);white-space:nowrap;pointer-events:none}
[dir="rtl"] .fbarwrap .fval{transform:translateX(50%)}
.fends{display:flex;justify-content:space-between;font-size:.625rem;color:var(--label-3);margin-top:3px}
.fzones{display:flex;font-size:.625rem;color:var(--label-3);line-height:1.2}
/* A zone is a quarter of the bar, 64px on a 320px phone: "Восстанавливается" or "En
   recuperación" don't fit and were cut to "Восстанав…". A name may spill past its zone instead,
   centred on it, and Ready starts at the bar's start so the middle one has room on both sides. */
.fzones .z{display:flex;justify-content:center;white-space:nowrap}
.fzones .z.ready{justify-content:flex-start}
.fzones .z.ready{width:25%}
.fzones .z.recovering{width:25%}
.fzones .z.fatigued{width:50%}
/* A headline number inside a card — tile weight without a tile around it, for the pair of
   readings at the top of the effort card. */
.stat-v{font-size:1.625rem;font-weight:600;letter-spacing:-.026em;line-height:1.1}
.mchips{display:flex;flex-wrap:wrap;gap:6px;margin-top:4px}
/* The import summary's "Check and choose" (components/ImportChoices.jsx, #931 #849). Closed it is
   one row like a menu item; open, the dates, two switches and one row per exercise name. */
.imp-choices{margin:4px 0 14px}
.imp-choices-h{color:var(--label)}
.imp-choices-h .tt,.imp-choices-h .ss{display:block}
.imp-choices-b{padding:0 2px}
.imp-dates{gap:8px;flex-wrap:wrap;justify-content:flex-start}
.imp-dates .timef.datef{margin:0;min-height:44px}
.imp-switches{margin-top:14px}
.imp-switch{gap:12px;padding:8px 2px;font-size:var(--fs-callout)}
.imp-names{gap:6px}
.imp-name{min-height:56px}
.imp-name.is-off .item-open{opacity:.5}
.imp-name .imp-sets{flex:none;font-variant-numeric:tabular-nums}
.imp-pick{margin-inline-start:6px;vertical-align:1px}
.mchip{font-size:var(--fs-caption);padding:4px 9px;border-radius:99px;background:var(--surface-2);color:var(--label-2)}
/* Untrained muscles are an invitation, not an alarm (stats redesign): the chip in the quiet fill
   with the full ink, as any other chip; the words say what it is. */
.mchip.miss{background:var(--surface-2);color:var(--label)}
button.mchip{border:none;font:inherit;font-size:var(--fs-caption);cursor:pointer}
/* "Exercises ›" on an untrained muscle picked on the map (#553), at the end of its row. On a
   narrow phone the row has no room for it (the name shrank to nothing at 320 and 360px, and the
   Russian chip poked out of the card), so it wraps to a line of its own, still at the end; the
   name keeps enough width to be read. The ::after stretches the tap area to 33px without making
   the chip look any bigger. */
.mchip.mfind{flex:none;display:inline-flex;align-items:center;gap:2px;padding-inline-end:6px;position:relative}
.mchip.mfind::after{content:"";position:absolute;inset:-5px 0}
.mrow.has-find{flex-wrap:wrap;row-gap:4px}
.mrow.has-find .nm{flex-basis:0;min-width:64px}
.mrow.has-find .mfind{margin-inline-start:auto}

/* --- stat tiles --- */
.tiles{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:12px}
.tile{background:var(--surface);border-radius:var(--r-card);padding:14px}
.tile .l{
  color:var(--label-2);font-size:var(--fs-footnote);font-weight:400;letter-spacing:-.004em;
  text-transform:none;display:flex;align-items:center;gap:5px;
}
.tile .l .icn{font-size:.875rem;color:var(--label)}
.tile .v{font-size:1.625rem;font-weight:600;letter-spacing:-.026em;margin-top:5px;line-height:1.1}
/* a tile that holds a count beside other counts (import summaries, the finish sheet, admin): the body size, not the headline figure */
.tile .v.v-sm{font-size:var(--fs-body);letter-spacing:var(--ls-body)}
.tile.tappable:active{background:var(--press-fill)}
/* The week streak (components/Streak.jsx): the flame, best + freezes, the medals, the parties.
   Colours that carry meaning get a darker ink in the light theme, so a bar or a snowflake keeps
   3:1 against white where the system orange, green and cyan do not. --gold-ink is also every
   yellow that is text or a thin line elsewhere (the weight goal, effort, PR badges, warnings,
   favourites): the system yellow is 1.6:1 on white, so in the light theme those read as blank
   space (design review 1.4.5). Fills and tints keep --yellow. */
:root{
  --streak-ink:var(--orange); --win-ink:var(--green); --frost:#64d2ff; --frost-soft:rgba(100,210,255,.16);
  --flame-soft:rgba(255,159,10,.14); --flame-glow:rgba(255,138,31,.3);
  --gold-ink:var(--yellow);
  /* The status greens and oranges as text, a glyph or a thin bar (the set-vs-last arrows, the
     weekly-sets status, a level's steps): the system colours in the dark theme, a darker shade of
     the same hue in the light one, where #34c759 and #ff9500 are 2:1 on white (1.4.5 features
     pass). 4.5:1 on the page and on a card. Fills and tints keep --green / --orange. */
  --green-ink:var(--green); --orange-ink:var(--orange);
  /* Red as words (a form's problem line, Integrations pass): the system red in the dark theme;
     in the light one #ff3b30 is 3.3:1 on the sheet, so the red preset's readable shade. */
  --red-ink:var(--red);
  /* Teal as words (a gym pin, a recovery row's glyph): #30b0c7 is 2.4:1 on white in the light theme. */
  --teal-ink:var(--teal);
  /* Blue as words (an activity row's glyph, gm-hooks): #0a84ff is 3.6:1 on white in the light theme. */
  --blue-ink:var(--blue);
}
:root[data-theme="light"]{
  --streak-ink:#e06a00; --win-ink:#1a7f37; --frost:#0a7fc4; --frost-soft:rgba(10,127,196,.12);
  --flame-soft:rgba(255,149,0,.12); --flame-glow:rgba(224,106,0,.22);
  --gold-ink:#8f5e00;
  --green-ink:#1a7f37; --orange-ink:#a85200;
  --red-ink:#d70015;
  --teal-ink:#0e7490;
  --blue-ink:#0058c4;
}
/* The flame: a warm gradient with a light core; three gentle flickers when it appears, then still. */
.flame{display:inline-block;flex:none;overflow:visible;vertical-align:-.12em}
.flame-s1{stop-color:#ff4d1a} .flame-s2{stop-color:#ff8a1f} .flame-s3{stop-color:#ffc23d}
.flame-s4{stop-color:#ffd76a} .flame-s5{stop-color:#fff4cf}
.flame.out .flame-s1{stop-color:#8e8e93} .flame.out .flame-s2{stop-color:#a1a1a6} .flame.out .flame-s3{stop-color:#b8b8bd}
.flame.out .flame-s4{stop-color:#d1d1d6} .flame.out .flame-s5{stop-color:#e5e5ea}
.flame-o,.flame-i{transform-box:fill-box;transform-origin:50% 100%}
/* Your own flame or freeze (Settings → Icons, lib/streak-icons.js): an openGym icon in its own
   colour or the emoji itself, in the same 1em box. The tints around it come from its colour
   (App.jsx writes --streak-ink, --flame-soft, --frost, --frost-soft per theme). */
.flame-own,.frz-own{display:inline-grid;place-items:center;width:1em;height:1em;line-height:1;flex:none;vertical-align:-.12em}
.flame-own .icn,.frz-own .icn{width:1em;height:1em;--icon-stroke:2}
.flame-own.own-icon{color:var(--streak-ink)}
.flame-own.lit.own-icon .icn{filter:drop-shadow(0 0 .18em var(--flame-glow))}
.flame-own.out{color:var(--label-3)}
.flame-own.out .own-e{filter:grayscale(1);opacity:.5}
.own-e{font-size:.92em;font-style:normal}
.frz-own.own-icon{color:var(--frost)}
.frz-g{display:inline-grid;place-items:center}
.flame.lit .flame-o{animation:flame-sway 1.5s ease-in-out .2s 3}
.flame.lit .flame-i{animation:flame-core 1s ease-in-out .2s 4}
@keyframes flame-sway{0%,100%{transform:none}35%{transform:skewX(-3deg) scaleY(1.04)}70%{transform:skewX(2deg) scaleY(.97)}}
@keyframes flame-core{0%,100%{transform:none}50%{transform:scale(.9,1.1)}}
.streak-flame-wrap{position:relative;display:inline-flex}
.streak-num{display:flex;align-items:center;gap:6px;margin-top:6px;font-size:2.125rem;font-weight:700;letter-spacing:-.03em;line-height:1.05;font-variant-numeric:tabular-nums}
.streak-num .flame{font-size:.92em;vertical-align:0}
.streak-side{display:flex;flex-direction:column;align-items:flex-end;gap:6px;text-align:end}

/* Freezes: a snowflake in a round chip, filled when banked, outlined while still to earn. */
.streak-meta{display:inline-flex;align-items:center;gap:8px}
.streak-freezes{display:inline-flex;gap:3px;vertical-align:middle;font-size:var(--fs-caption2)}
.frz{display:inline-grid;place-items:center;width:1.6em;height:1.6em;border-radius:50%;color:var(--label-3);box-shadow:inset 0 0 0 1px var(--label-4)}
.frz .icn{font-size:1.05em}
.frz.on{color:var(--frost);background:var(--frost-soft);box-shadow:none;--icon-stroke:2}
.streak-freezes.big{font-size:.875rem;gap:4px}
.tile-freezes{margin-inline-start:8px;font-size:var(--fs-caption2)}

/* The medals: one per milestone, tiers bronze to legend; one still to earn is a dashed outline. */
.medal{display:inline-block;flex:none;overflow:visible}
.medal-ring{fill:none;stroke-width:1}
.medal-bronze .medal-rib{fill:#9a4f22} .medal-bronze .medal-disc{fill:#cd7f3e} .medal-bronze .medal-ring{stroke:#f2b27a} .medal-bronze .medal-star{fill:#f7cba3}
.medal-silver .medal-rib{fill:#6f7a88} .medal-silver .medal-disc{fill:#a9b3bf} .medal-silver .medal-ring{stroke:#eef2f6} .medal-silver .medal-star{fill:#f4f7fa}
.medal-gold .medal-rib{fill:#b06f12} .medal-gold .medal-disc{fill:#f2b81c} .medal-gold .medal-ring{stroke:#ffe58a} .medal-gold .medal-star{fill:#fff1b8}
.medal-platinum .medal-rib{fill:#2f6f86} .medal-platinum .medal-disc{fill:#78c9df} .medal-platinum .medal-ring{stroke:#dff6ff} .medal-platinum .medal-star{fill:#effbff}
.medal-legend .medal-rib{fill:#a82a0b} .medal-legend .medal-disc{fill:#ff6a2b} .medal-legend .medal-ring{stroke:#ffd36b} .medal-legend .medal-star{fill:#ffe9a8}
.medal-bronze .medal-rib-back{fill:#7a3c17} .medal-silver .medal-rib-back{fill:#566070} .medal-gold .medal-rib-back{fill:#8a560b}
.medal-platinum .medal-rib-back{fill:#235668} .medal-legend .medal-rib-back{fill:#821f07} .medal-locked .medal-rib-back{fill:var(--label-4);opacity:.7}
.medal-locked .medal-rib{fill:var(--label-4)}
.medal-locked .medal-disc{fill:none;stroke:var(--label-3);stroke-width:1.3;stroke-dasharray:2.4 2}
.medal-locked .medal-ring,.medal-locked .medal-star{display:none}
.streak-badges{display:grid;grid-template-columns:repeat(5,1fr);gap:6px;margin-top:14px}
.streak-badge{display:flex;flex-direction:column;align-items:center;gap:4px;min-width:0;padding:10px 0 8px;border-radius:12px;background:var(--surface-2);color:var(--label-2)}
.streak-badge-art{position:relative;display:inline-flex;font-size:1.75rem}
.streak-badge .lk{position:absolute;inset-inline-end:-4px;bottom:-1px;font-size:.875rem;padding:2px;border-radius:50%;background:var(--surface-2);color:var(--label-2);--icon-stroke:2}
.streak-badge .n{font-size:var(--fs-footnote);font-weight:600;font-variant-numeric:tabular-nums}
.streak-badge.got{color:var(--label)}
.streak-next{margin-top:14px}
/* Your level (lib/levels.js) on the streak card: the number in a soft tile, the bar to the next
   one beside it; the whole row opens the badges sheet. Pinned badges sit beside the profile
   picture, small and in a row, like pins on a jacket. */
.level-bar{display:flex;align-items:center;gap:12px;width:100%;margin-top:14px;padding:10px 12px;border:0;border-radius:var(--r);background:var(--surface);color:var(--label);font:inherit;text-align:start;cursor:pointer;touch-action:manipulation;transition:background var(--fast)}
.level-bar:active{background:var(--press-fill)}
.level-n{flex:none;display:grid;justify-items:center;min-width:44px;line-height:1}
.level-k{font-size:var(--fs-caption);color:var(--label-2)}
.level-n b{font-size:var(--fs-title2);font-weight:700;font-variant-numeric:tabular-nums;margin-top:2px;color:var(--streak-ink)}
.level-m{flex:1;min-width:0;display:grid}
.level-bar .chev{flex:none;color:var(--label-3)}
.lv-parts{display:flex;flex-wrap:wrap;gap:6px 14px}
.badge-pick{display:grid;grid-template-columns:repeat(auto-fill,minmax(132px,1fr));gap:8px}
.badge-opt{position:relative;display:flex;align-items:center;gap:10px;min-height:52px;padding:8px 12px;border:0;border-radius:var(--r);background:var(--surface);color:var(--label);font:inherit;font-size:var(--fs-footnote);text-align:start;cursor:pointer;touch-action:manipulation;transition:background var(--fast),box-shadow var(--fast)}
.badge-opt:active{background:var(--press-fill)}
.badge-opt.on{box-shadow:inset 0 0 0 2px var(--acc)}
.badge-opt-art{flex:none;font-size:1.625rem;display:inline-grid;place-items:center}
.badge-opt-t{min-width:0;line-height:var(--lh-small);text-wrap:pretty}
.badge-opt-pin{position:absolute;top:6px;inset-inline-end:6px;font-size:var(--fs-caption);color:var(--acc-ink)}
.badge-crown{display:inline-grid;place-items:center;color:var(--gold-ink)}
.pinned-badges{flex:none;display:inline-flex;gap:2px;font-size:var(--fs-title3);margin-inline-end:4px}
.streak-hint{margin-top:10px}
.streak-what{margin-top:2px}
.streak-how{display:flex;align-items:center;gap:6px;width:100%;min-height:44px;margin-top:8px;margin-bottom:-6px;padding:0;border:0;background:none;color:var(--acc-ink);font:inherit;font-size:var(--fs-subhead);text-align:start;cursor:pointer}
.streak-how .chev{margin-inline-start:auto;color:var(--label-3);font-size:.875rem}
.streak-how:active{opacity:.6}
.streak-frozen{display:flex;align-items:flex-start;gap:6px;margin-top:6px}
.streak-frozen .frz-g{flex:none;margin-top:2px;color:var(--frost)}

/* A progress bar (streak card, challenges): 8px, fully rounded, the fill clipped to the true ratio
   (no stub at zero) and sliding to a new value, from empty when it first appears. */
.pbar-t{display:flex;justify-content:space-between;align-items:baseline;gap:8px;margin-bottom:6px;color:var(--label-2)}
.pbar-n{flex:none;font-variant-numeric:tabular-nums}
.pbar{display:block;height:8px;border-radius:99px;background:var(--surface-2);overflow:hidden}
:root[data-theme="light"] .pbar{background:var(--surface-3)}
.pbar i{display:block;height:100%;border-radius:inherit;background:var(--streak-ink);
  clip-path:inset(0 calc((1 - var(--p, 0)) * 100%) 0 0 round 99px);transition:clip-path .7s cubic-bezier(.23,1,.32,1)}
@starting-style{.pbar i{clip-path:inset(0 100% 0 0 round 99px)}}
[dir="rtl"] .pbar i{clip-path:inset(0 0 0 calc((1 - var(--p, 0)) * 100%) round 99px)}
@starting-style{[dir="rtl"] .pbar i{clip-path:inset(0 0 0 100% round 99px)}}

/* The party: a warm banner in the card, its icon popping in on a burst of confetti (under 1.2 s). */
.streak-party{position:relative;display:flex;align-items:center;gap:12px;width:100%;margin-top:12px;padding:8px 14px 8px 8px;border:0;border-radius:16px;
  background:rgba(255,159,10,.14);color:var(--label);font:inherit;font-size:var(--fs-subhead);font-weight:600;line-height:1.3;letter-spacing:-.01em;text-align:start;cursor:pointer;
  animation:party-in .42s cubic-bezier(.23,1,.32,1) both;touch-action:manipulation}
[dir="rtl"] .streak-party{padding:8px 8px 8px 14px}
@media (hover:hover) and (pointer:fine){.streak-party:hover{background:rgba(255,159,10,.2)}.streak-party.gold:hover{background:rgba(255,214,10,.24)}}
.streak-party:active{transform:scale(var(--press-scale-card));transition:transform var(--fast) var(--ease)}
.streak-party.gold{background:rgba(255,214,10,.18)}
.streak-party.is-week{background:var(--flame-soft)}
.streak-party-icon{position:relative;flex:none;display:grid;place-items:center;width:42px;height:42px;border-radius:50%;background:var(--surface);font-size:1.875rem}
.streak-party-art{display:inline-flex;animation:party-pop .55s cubic-bezier(.34,1.56,.64,1) .08s both}
.streak-party-text{min-width:0;text-wrap:pretty}
.streak-party.still,.streak-party.still .streak-party-art{animation:none}
.streak-party .sparks,.burst{position:absolute;inset:50% auto auto 50%;pointer-events:none}
.burst i{position:absolute;width:4px;height:8px;margin:-4px -2px;border-radius:1.5px;background:var(--orange);opacity:0;animation:burst .9s cubic-bezier(.23,1,.32,1) .12s both}
.burst i:nth-child(3n+1){background:var(--acc)}
.burst i:nth-child(3n+2){background:var(--yellow)}
.burst i:nth-child(4n){width:5px;height:5px;margin:-2.5px;border-radius:50%}
.ch-party.gold .burst i:nth-child(3n+1){background:var(--yellow)}
@keyframes party-in{from{opacity:0;transform:translateY(8px) scale(.98)}to{opacity:1;transform:none}}
@keyframes party-pop{from{opacity:0;transform:scale(.6) rotate(-14deg)}to{opacity:1;transform:none}}
@keyframes burst{0%{opacity:1;transform:translate(0,0) rotate(0) scale(.5)}70%{opacity:1}100%{opacity:0;transform:translate(var(--dx),var(--dy)) rotate(var(--rot)) scale(1)}}
@media (prefers-reduced-motion: reduce){
  .flame.lit .flame-o,.flame.lit .flame-i,.streak-party,.streak-party-art,.burst i{animation:none}
  .pbar i{transition:none}
  .burst{display:none}
}

/* Monthly challenges (components/Challenges.jsx): Home's card, Stats' trophy shelf. */
.ch-head{display:flex;align-items:center;gap:10px;flex:1;min-width:0;padding:0;border:0;background:none;color:inherit;font:inherit;text-align:start;cursor:pointer}
.ch-head-t{display:flex;flex-direction:column;gap:1px;min-width:0;flex:1}
/* wraps rather than cut: on a 320px phone the fold and × left "This month's chall…" */
.ch-head .ttl{font-size:var(--fs-callout);font-weight:600;letter-spacing:-.01em;line-height:1.25;overflow-wrap:break-word;text-wrap:balance}
.ch-sub{display:block;font-size:var(--fs-footnote);color:var(--label-2);font-variant-numeric:tabular-nums}
.challenges-stats .ch-sub{margin:-4px 0 2px}
.ch-list{display:flex;flex-direction:column;gap:14px;margin-top:14px}
.ch-row{display:flex;align-items:center;gap:12px}
.ch-ic{display:inline-flex;align-items:center;justify-content:center;flex:none;width:32px;height:32px;border-radius:10px;background:var(--surface-2);color:var(--label-2);font-size:var(--fs-body)}
.ch-row.done .ch-ic{background:rgba(48,209,88,0.18);background:color-mix(in srgb,var(--green) 18%,transparent);color:var(--win-ink)}
.ch-body{flex:1;min-width:0}
.ch-t{display:flex;justify-content:space-between;align-items:baseline;gap:10px;font-size:var(--fs-subhead);font-weight:500;letter-spacing:-.01em;line-height:1.3}
.ch-name{min-width:0;text-wrap:pretty}
.ch-n{flex:none;display:inline-flex;align-items:center;gap:3px;font-size:var(--fs-footnote);font-weight:500;color:var(--label-2)}
.ch-row.done .ch-n{color:var(--win-ink)}
.ch-ok{font-size:var(--fs-caption);--icon-stroke:2.6}
.ch-bar{margin-top:7px}
.ch-row.done .pbar i,.ch-mini .done i{background:var(--win-ink)}
.ch-mini{display:grid;grid-template-columns:repeat(3,1fr);gap:6px;margin-top:12px}
.ch-mini .pbar{height:5px}
.ch-note{display:flex;align-items:center;gap:6px;margin-top:14px}
.ch-crown{color:var(--gold-ink)}
.challenges.gold{background:rgba(255,214,10,.08);background:color-mix(in srgb,var(--yellow) 8%,var(--surface))}
.ch-party .streak-party-icon .ch-crown{font-size:1.5rem;--icon-stroke:2}
.ch-shelf-h{margin:20px 0 8px;font-size:var(--fs-footnote);font-weight:600;letter-spacing:-.004em;color:var(--label)}
.ch-shelf{display:grid;grid-template-columns:repeat(auto-fill,minmax(84px,1fr));gap:8px;padding-top:6px}
.ch-month{position:relative;display:flex;flex-direction:column;align-items:center;gap:6px;padding:13px 4px 9px;border-radius:12px;background:var(--surface-2)}
.ch-medals{display:inline-flex;align-items:center;gap:1px;min-height:22px;font-size:1.3125rem}
.ch-slot{width:11px;height:11px;margin:0 4px;border-radius:50%;box-shadow:inset 0 0 0 1.5px var(--label-3)}
.ch-m{font-size:var(--fs-caption);font-weight:600;color:var(--label-2);white-space:nowrap}
.ch-month.gold{background:rgba(255,214,10,0.12);background:color-mix(in srgb,var(--yellow) 12%,var(--surface-2))}
.ch-month.gold .ch-m{color:var(--label)}
.ch-month.gold>.ch-crown{position:absolute;top:-9px;left:50%;transform:translateX(-50%);padding:2px 5px;border-radius:9px;background:var(--surface);font-size:var(--fs-body);box-sizing:content-box;--icon-stroke:2}
.ch-shelf-empty{display:flex;align-items:center;gap:12px;padding:12px 14px;border-radius:12px;background:var(--surface-2)}
.ch-shelf-empty .ch-medals{font-size:var(--fs-title2);gap:2px}
/* the workout summary: time and volume share the first row, sets get the wider cell of the second
   because "15 sets · 15 work" does not fit a half */
.center .tiles.fin{grid-template-columns:repeat(6,1fr)}
.tiles.fin .tile{grid-column:span 3;min-width:0}
.tiles.fin .tile.wide{grid-column:span 4}
.tiles.fin .tile.narrow{grid-column:span 2}

/* Stats → exercise progress, one row per workout: the date on one line in its own column, the sets
   flush to the end. With both spans free to wrap, "Fri 16 / Oct" broke in two and every set column
   started at a different x (design review 1.4.5, app-screen rule: figures line up). */
.ex-hist{align-items:baseline;gap:12px;padding:6px 0;border-bottom:var(--hair) solid var(--sep)}
.ex-hist-d{flex:none;white-space:nowrap}
.ex-hist-s{min-width:0;text-align:end;text-wrap:pretty}

.ex-best{margin-bottom:6px;line-height:1.4}
.ex-best>.icn{display:inline-block;vertical-align:-2px;margin-inline-end:5px}

/* --- PR badge --- */
.pr{
  display:inline-flex;align-items:center;gap:4px;
  background:rgba(255,214,10,0.18);background:color-mix(in srgb,var(--yellow) 18%,transparent);color:var(--gold-ink);
  border-radius:6px;padding:3px 8px;font-size:var(--fs-caption);font-weight:500;
}
.pr .icn{font-size:var(--fs-footnote)}

/* --- toast --- */
#toast{
  position:fixed;left:50%;transform:translateX(-50%) translateY(6px);
  bottom:calc(96px + var(--sab));z-index:200;
  background:var(--surface-2);background:color-mix(in srgb,var(--surface-2) 88%,transparent);
  -webkit-backdrop-filter:saturate(180%) blur(20px);backdrop-filter:saturate(180%) blur(20px);
  /* 22px, not a pill radius: one line (about 41px high) still reads as a pill, and a toast that
     wraps to four lines is a rounded box instead of a circle over the page. */
  border-radius:var(--r-xl);padding:11px 20px;font-size:var(--fs-subhead);font-weight:500;
  box-shadow:0 10px 30px -6px rgba(0,0,0,.5);
  opacity:0;pointer-events:none;transition:opacity var(--med),transform var(--med) var(--ease);
  /* As wide as its text up to 88vw. Without a width, left:50% left it half the screen to wrap
     in, so a long message stood as a narrow column. */
  width:max-content;max-width:88vw;text-align:center;
}
#toast.show{opacity:1;transform:translateX(-50%) translateY(0)}
/* With an action (Undo): the message, then the button at the end, and the toast takes taps. */
#toast.has-action{pointer-events:auto;display:flex;align-items:center;gap:6px;padding:4px 6px 4px 6px;text-align:start}
#toast.has-action .toast-msg{flex:1;min-width:0;padding:7px 0}
#toast .toast-act{flex:none;display:inline-flex;align-items:center;gap:5px;color:var(--acc-ink);font-weight:700;padding:8px 12px;border-radius:14px;min-height:36px}
#toast .toast-act:active{background:var(--label-4);background:color-mix(in srgb,var(--label) 10%,transparent)}
#toast .toast-act .icn{font-size:var(--fs-callout)}
#toast .toast-x{flex:none;display:grid;place-items:center;width:36px;height:36px;border-radius:50%;color:var(--label-2)}
#toast .toast-x:active{background:var(--label-4);background:color-mix(in srgb,var(--label) 10%,transparent)}
#toast .toast-x .icn{font-size:var(--fs-subhead)}
body.no-tabbar #toast{bottom:calc(24px + var(--sab))}
body.no-tabbar.resting #toast{bottom:calc(100px + var(--sab))}

/* --- back to top (components/ScrollTopButton.jsx) --- */
/* Above the tab bar, at the end of the 560px column on a computer, and up over the rest bar while
   it is there. Only transform and opacity move: it pops in with a small overshoot and eases out
   without one. Visibility goes last on the way out, so a hidden button takes no taps or focus.
   The Halloween decorations live at the top of the screen and on the cards, never down here. */
#totop{
  position:fixed;inset-inline-end:max(16px,calc(50vw - 264px));bottom:calc(80px + var(--sab));z-index:45;
  width:44px;height:44px;border-radius:50%;display:grid;place-items:center;
  background:var(--surface-raised);color:var(--acc-ink);border:var(--hair) solid var(--raised-line);
  box-shadow:0 8px 22px -8px rgba(0,0,0,.5);
  opacity:0;transform:translateY(10px) scale(.6);visibility:hidden;pointer-events:none;
  transition:opacity var(--fast),transform var(--med) var(--ease),visibility 0s linear var(--med);
}
#totop.on{
  opacity:1;transform:none;visibility:visible;pointer-events:auto;
  transition:opacity var(--fast),transform 380ms cubic-bezier(.3,1.5,.5,1),visibility 0s;
}
:root[data-theme="light"] #totop{background:var(--surface)}
#totop:active{transform:scale(var(--press-scale-sm))}
#totop:focus-visible{outline:2px solid var(--acc-ink);outline-offset:2px}
#totop .icn{font-size:1.3125rem;--icon-stroke:2.1}
body.resting #totop{bottom:calc(172px + var(--sab))}
/* While it shows, the page ends a button's height further up, so the last row's controls scroll
   out from under it rather than sitting beneath it. */
body.totop-on #app{padding-bottom:calc(144px + var(--sab))}
body.totop-on.resting #app{padding-bottom:calc(232px + var(--sab))}

/* ---------------------------------------------------------------- misc --- */
.empty{text-align:center;color:var(--label-2);padding:44px 20px;font-size:var(--fs-subhead);line-height:1.45}
.empty .ico{font-size:2.125rem;color:var(--label-2);margin-bottom:12px;display:flex;justify-content:center}
/* An empty list with its first action in place (components/EmptyState.jsx, P9): the sentence and
   the button together, centred in a quiet frame where the rows will appear. */
.empty-state{background:var(--surface);border-radius:var(--r-card);padding:28px 20px 22px;margin-block:4px 16px}
.empty-state.in-sect{background:none;margin:0;padding:22px 16px 18px}
.empty-state .ico{font-size:1.875rem;margin-bottom:10px}
.empty-t{font-size:var(--fs-body);font-weight:600;color:var(--label);margin-bottom:4px}
.empty-x{text-wrap:pretty}
.empty-acts{display:flex;flex-direction:column;align-items:center;gap:8px;margin-top:16px}
.empty-acts>.btn{width:auto;min-width:min(240px,100%);padding-inline:20px}
.steps-list{
  padding-inline-start:18px;color:var(--label-2);font-size:var(--fs-subhead);line-height:1.5;
  display:flex;flex-direction:column;gap:9px;
}
.steps-list::marker{color:var(--label-3)}

/* --- month calendar --- */
.cal-grid{display:grid;grid-template-columns:repeat(7,1fr);gap:5px;margin-top:10px}
.cal-h{text-align:center;font-size:var(--fs-caption);color:var(--label-2);font-weight:500;padding:2px 0}
.cal-d{
  aspect-ratio:1;border-radius:10px;background:var(--surface);
  display:flex;flex-direction:column;align-items:center;justify-content:center;gap:3px;
  font-weight:400;font-size:var(--fs-subhead);color:var(--label);transition:background var(--fast);
}
.cal-d:active{background:var(--press-fill)}
.cal-d.has{background:var(--acc-soft);color:var(--acc-ink)}
.cal-d.today{box-shadow:inset 0 0 0 1.8px var(--acc)}
.cal-d i{width:5px;height:5px;border-radius:50%;background:transparent}
.cal-d i.done{background:var(--acc)}
.cal-d i.plan{background:var(--label-3)}
.cal-d i.ovr{background:var(--orange)}
.cal-d i.noted{background:var(--indigo)}
.cal-d i.recov{background:var(--teal)}
/* A day with a run or a match (lib/activities.js). */
.cal-d i.sport{background:var(--blue)}
/* openNutrition's fasting window on Home (components/SisterApps.jsx FastingLine). */
.fast-line{display:flex;gap:6px;align-items:center;justify-content:center;margin-top:6px;text-align:center}
/* A note pinned at the active gym (lib/journal.js): the gym's map pin, in teal. */
.exnote.gym-pin{color:var(--teal-ink)}
.wk-gym-pin{margin:0 2px 10px}
/* A recovery session's row (components/RecoverySheet.jsx): the teal of its calendar dot. */
.rec-i{background:color-mix(in srgb,var(--teal) 16%,transparent);color:var(--teal-ink)}
@supports not (color: color-mix(in srgb, red 50%, blue)){.rec-i{background:var(--surface-3)}}
/* An activity's row (components/ActivitySheet.jsx): the blue of its calendar dot. */
.act-i{background:color-mix(in srgb,var(--blue) 16%,transparent);color:var(--blue-ink)}
@supports not (color: color-mix(in srgb, red 50%, blue)){.act-i{background:var(--surface-3)}}
/* A planned day gone by without a workout: a hollow ring, not the plan's grey dot (that one is a
   day still to come). A trained day that was moved: the trained dot with an orange ring round it. */
.cal-d i.miss,.cal-legend i.miss{background:transparent;box-shadow:inset 0 0 0 1.3px var(--label-2)}
.cal-d i.moved{outline:1.4px solid var(--orange-ink);outline-offset:1.4px}
.cal-d.sel-day{box-shadow:inset 0 0 0 1.5px var(--label-3)}
.wk-ring.miss{width:.5em;height:.5em;box-shadow:inset 0 0 0 1.5px var(--label-2)}
.wk-note-a{display:block;margin-top:6px;padding:0;border:0;background:none;color:var(--acc-ink);font:inherit;font-weight:500;cursor:pointer;min-height:24px}
.cal-legend{display:flex;gap:14px;justify-content:center;margin-top:12px;font-size:var(--fs-caption);color:var(--label-3)}
.cal-legend i{display:inline-block;width:6px;height:6px;border-radius:50%;margin-inline-end:5px}
/* The streak in the calendar (components/StreakCalendar.jsx): an eighth column with each week's
   mark, a frozen week washed in the freeze's colour, one line on the tapped week. The marks are
   shapes as well as colours (flame, freeze, ring, dashed ring), so they read without colour. */
.cal-grid.with-wk{grid-template-columns:repeat(7,1fr) 26px}
.cal-wk{grid-column:8;align-self:stretch;display:grid;place-items:center;min-height:24px;padding:0;border:0;border-radius:9px;background:none;color:inherit;font-size:var(--fs-subhead);cursor:pointer;touch-action:manipulation;transition:background var(--fast)}
button.cal-wk:active{background:var(--press-fill)}
.cal-wk.sel{background:var(--surface-2);box-shadow:inset 0 0 0 1.5px var(--label-3)}
.cal-d.wk-frozen{background:var(--frost-soft)}
.wk-ring{display:inline-block;width:.62em;height:.62em;border-radius:50%;box-shadow:inset 0 0 0 1.5px var(--label-3)}
.wk-ring.open{box-shadow:none;border:1.5px dashed var(--streak-ink);width:.72em;height:.72em;box-sizing:border-box}
.wk-frz{display:inline-grid;place-items:center;color:var(--frost);--icon-stroke:2}
/* A sick or travel week (1.4.5): the day note's icon, washed like a frozen week but in the plain
   surface tint, so it reads as "carried, not earned" without borrowing the freeze's colour. */
.wk-exc{display:inline-grid;place-items:center;color:var(--label-2);--icon-stroke:2;font-size:.92em}
.cal-d.wk-excused{background:var(--surface-2)}
.streak-excused{display:flex;align-items:flex-start;gap:6px;margin-top:6px}
.streak-excused .wk-exc{flex:none;margin-top:2px}
.wk-legend{flex-wrap:wrap;row-gap:6px;margin-top:8px}
.wk-legend > span{display:inline-flex;align-items:center;gap:5px}
.wk-legend-g{display:inline-grid;place-items:center;flex:none;width:18px;font-size:.875rem}
.wk-note{display:flex;align-items:flex-start;gap:8px;min-height:2.8em;margin-top:12px;padding:10px 12px;border-radius:var(--r);background:var(--surface);line-height:var(--lh-small);text-wrap:pretty}
.wk-note b{font-weight:600}
.wk-note-g{flex:none;display:inline-grid;place-items:center;width:1.2em;margin-top:1px;font-size:var(--fs-subhead)}
/* The streak's freeze rule (components/StreakRule.jsx): three choices as rows, a check on the
   picked one, and the line on what saving means. */
.rule-opts{display:grid;gap:8px}
.rule-opt{display:flex;align-items:flex-start;gap:12px;width:100%;padding:12px 14px;border:0;border-radius:var(--r);background:var(--surface);color:var(--label);font:inherit;text-align:start;cursor:pointer;touch-action:manipulation;transition:background var(--fast),box-shadow var(--fast)}
.rule-opt:active{background:var(--press-fill)}
.rule-opt.on{box-shadow:inset 0 0 0 2px var(--acc)}
.rule-dot{flex:none;display:grid;place-items:center;width:22px;height:22px;margin-top:1px;border-radius:50%;box-shadow:inset 0 0 0 1.5px var(--label-3);font-size:var(--fs-footnote);color:var(--on-acc);--icon-stroke:2.4}
.rule-opt.on .rule-dot{background:var(--acc);box-shadow:none}
.rule-txt{display:grid;gap:2px;min-width:0}
.rule-t{font-weight:600;font-size:var(--fs-callout)}
.rule-d{font-size:var(--fs-footnote);color:var(--label-2);line-height:var(--lh-small);text-wrap:pretty}
.rule-note{display:flex;align-items:flex-start;gap:8px;margin-top:12px;padding:10px 12px;border-radius:var(--r);background:var(--acc-soft);color:var(--label);line-height:var(--lh-small)}
.rule-note .icn{flex:none;margin-top:1px;color:var(--acc-ink)}
.rule-welcome .rule-opt{background:var(--surface-2)}
.rule-welcome-t{font-weight:600;font-size:var(--fs-title3);letter-spacing:var(--ls-title)}
.wk-note-r{color:var(--label-2)}
/* The calendar's head: the streak, what it counts, the freezes, the how-to the first time. */
.streak-sum{margin-bottom:14px}
.streak-sum-top{display:flex;align-items:center;gap:10px}
.streak-sum-flame{display:inline-grid;place-items:center;width:40px;height:40px;border-radius:50%;background:var(--flame-soft);font-size:1.5rem;flex:none}
.streak-sum-n{font-size:var(--fs-title3);font-weight:700;letter-spacing:var(--ls-title);line-height:var(--lh-title);font-variant-numeric:tabular-nums}
.streak-sum-i{flex:none;color:var(--label-2)}
.streak-sum-frz{display:flex;align-items:center;gap:8px;margin-top:10px;padding-inline-start:50px;line-height:var(--lh-small)}
.streak-sum-frz .streak-freezes{font-size:var(--fs-caption);flex:none}
.streak-howto{margin-top:12px;padding:12px 14px 14px;border-radius:var(--r-lg);background:var(--surface);animation:howto-in var(--med) var(--ease) both}
.streak-howto-t{font-weight:600;font-size:var(--fs-subhead);margin-bottom:6px}
.streak-howto ul{list-style:none;margin:0 0 12px;padding:0;display:grid;gap:8px;font-size:var(--fs-footnote);line-height:var(--lh-small);color:var(--label-2)}
.streak-howto li{display:flex;align-items:flex-start;gap:8px}
.streak-howto li .wk-legend-g{margin-top:1px}
@keyframes howto-in{from{opacity:0;transform:translateY(-4px)}to{opacity:1;transform:none}}
@media (prefers-reduced-motion: reduce){.streak-howto{animation:none}}
/* --- openGym date field + picker (#809, components/DateField.jsx) ---
   The field is a button dressed as the field or row value it replaces; the picker reuses the
   calendar's cells above. Cells are at least 44px tall: at 320px seven columns cannot also be
   44px wide, so the grid gives up gap before it gives up height. */
.datef{display:flex;align-items:center;justify-content:space-between;gap:10px;text-align:start;cursor:pointer;
  min-width:0;max-width:100%;color:var(--label)}
.datef time,.datef .datef-ph{min-width:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.datef .datef-ph{color:var(--label-3)}
.datef>.icn{flex:none;color:var(--label-3);font-size:1.125rem}
.field.datef:focus-visible{outline:none;box-shadow:inset 0 0 0 2px var(--acc)}
.timef.datef{display:inline-flex;min-height:32px;margin-inline-start:auto}
.datep-label{text-align:center;margin-bottom:2px}
.datep-head{margin-bottom:2px;gap:6px}
.datep-title{display:inline-flex;align-items:center;gap:4px;min-height:44px;padding:0 8px;border-radius:10px;min-width:0}
.datep-title .datep-t{font-size:var(--fs-title3);font-weight:600;letter-spacing:-.021em;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.datep-title>.icn{flex:none;font-size:.875rem;color:var(--label-3)}
.datep-title:active{background:var(--surface)}
.datep-grid{gap:4px}
.datep-grid .cal-d,.datep-m{aspect-ratio:auto;min-height:44px;font-variant-numeric:tabular-nums}
.datep .cal-d.sel{background:var(--acc);color:var(--on-acc);font-weight:600}
.datep .cal-d:disabled{opacity:.3;cursor:default}
.datep-months{display:grid;grid-template-columns:repeat(3,1fr);gap:8px;margin-top:10px}
.datep-m{min-height:52px;font-size:var(--fs-callout)}
.datep-today{margin-top:12px;width:100%}

/* --- accent swatches --- */
.swatches{display:flex;gap:12px;flex-wrap:wrap}
.swatch{width:32px;height:32px;border-radius:50%;flex:none;position:relative;transition:transform var(--fast)}
.swatch:active{transform:scale(var(--press-scale-sm))}
/* The ring takes no taps: over the own colour it lay on the colour input, so the picker never opened. */
.swatch.on::after{content:'';position:absolute;inset:-4px;border-radius:50%;box-shadow:0 0 0 2px var(--label);pointer-events:none}
/* The user's own colour (Settings → Accent color): a rainbow ring until there is one, then filled
   with it. The native colour input lies over it, invisible, so the tap lands on the input itself. */
.swatch-own{display:inline-flex;align-items:center;justify-content:center;font-size:var(--fs-subhead);--icon-stroke:2.4}
.swatch-own.unset{
  background:radial-gradient(circle,var(--surface) 0 52%,transparent 54%),
    conic-gradient(#ff453a,#ff9f0a,#ffd60a,#30d158,#40c8e0,#0a84ff,#bf5af2,#ff375f,#ff453a);
  color:var(--label-2);
}
.swatch-input{position:absolute;inset:0;width:100%;height:100%;opacity:0;border:0;padding:0;margin:0;border-radius:50%;cursor:pointer;-webkit-appearance:none;appearance:none}
.swatch-note{margin-top:-4px}
/* Settings → App icon: the previews in the shape of a home-screen icon, the chosen one ringed like a swatch. */
.app-icons{flex-basis:100%;padding-inline-start:41px;display:grid;grid-template-columns:repeat(auto-fill,minmax(52px,1fr));gap:12px}
.app-icon{position:relative;aspect-ratio:1;max-width:60px;border-radius:23%;padding:0;transition:transform var(--fast)}
.app-icon img{width:100%;height:100%;display:block;border-radius:inherit;box-shadow:0 0 0 .5px var(--sep)}
.app-icon:active{transform:scale(var(--press-scale-sm))}
.app-icon:disabled{opacity:1}
.app-icon.on::after{content:'';position:absolute;inset:-4px;border-radius:27%;box-shadow:0 0 0 2px var(--acc);pointer-events:none}
/* Settings → Apple Watch → Rest timer: two watch screens side by side, the chosen one ticked (like Display & Brightness). */
.looks{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,132px),1fr));gap:12px;padding:16px}
.look{display:flex;flex-direction:column;align-items:center;gap:8px;min-height:44px;padding:0;text-align:center}
.look img{width:110px;max-width:100%;height:auto;display:block;border-radius:14px;box-shadow:0 0 0 .5px var(--sep)}
.look-t{font-size:var(--fs-subhead);color:var(--label-2);overflow-wrap:anywhere}
.look.on .look-t{color:var(--label)}
.look-k{width:24px;height:24px;border-radius:50%;box-shadow:inset 0 0 0 1.5px var(--label-2);display:flex;align-items:center;justify-content:center;font-size:14px;--icon-stroke:3}
.look.on .look-k{background:var(--acc);color:var(--on-acc);box-shadow:none}
.look:focus-visible{outline:2px solid var(--acc);outline-offset:2px;border-radius:14px}

/* --- supersets --- */
.ss-label{
  font-size:var(--fs-caption);font-weight:600;letter-spacing:-.004em;text-transform:none;
  color:var(--acc-ink);margin-block:8px 5px;margin-inline-start:4px;display:flex;align-items:center;gap:5px;
}
.ss-label .icn{font-size:var(--fs-footnote)}
/* The routine editor's label opens the superset's name and rest (#292). */
.ss-label-btn{background:none;border:0;padding:4px 6px;margin-inline-start:-2px;border-radius:8px;cursor:pointer;font:inherit;font-size:var(--fs-caption);font-weight:600;min-height:28px;max-width:100%}
.ss-label-btn:active{background:var(--press-fill)}
.ss-label-btn .ss-label-name{overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.ss-label-btn .dim{font-weight:500;white-space:nowrap}
/* A1, A2…: a member's place in the round (#293). */
.ss-pos{flex:none;min-width:26px;height:22px;padding:0 5px;border-radius:7px;display:inline-flex;align-items:center;justify-content:center;font-size:.7188rem;font-weight:700;color:var(--acc-ink);background:var(--acc-soft, var(--surface-2))}
.item.in-ss{box-shadow:inset 3px 0 0 var(--acc)}
/* A past workout's detail: each exercise opens its history, and a superset's exercises share the
   routine editor's label and bar. */
.wd-ex{margin-bottom:12px;cursor:pointer;border-radius:10px}
.wd-ex>.grow{flex:1;min-width:0}
/* the sets under each exercise name: the second voice. .ss had no rule outside .item, so they came
   out at 17px in full ink, as loud as the name above them (design review 1.4.5). */
/* A saved set, its arrow and its note mark stay on one line. */
.wd-set{white-space:nowrap}
.wd-ex .ss{font-size:var(--fs-subhead);line-height:1.35;color:var(--label-2);margin-top:2px}
.wd-thumb{background:none;border:none;padding:0;cursor:pointer;display:block;flex:none}
.wd-ex:not(.tap-host):active{background:var(--press-fill)}
.wd-ss{box-shadow:inset 3px 0 0 var(--acc);padding-inline-start:11px;margin-bottom:12px}
.wd-ss .ss-label{margin:0 0 8px}
.wd-ss .wd-ex:last-child{margin-bottom:0}
.ss-card{
  border-radius:var(--r-lg);padding:14px;
  background:var(--surface);box-shadow:inset 0 0 0 1.5px var(--acc-line);
}
.workout-swipe-surface{touch-action:pan-y}
.workout-swipe-stack{position:relative;isolation:isolate;overflow:hidden}
.workout-swipe-stack>.workout-swipe-card,.workout-swipe-stack>.workout-swipe-preview{min-width:0}
.workout-swipe-card{position:relative;z-index:2;background:var(--bg)}
.workout-swipe-preview{position:absolute;z-index:1;top:0;inset-inline-start:0;width:100%;pointer-events:none;background:var(--bg)}
/* A superset nests a card inside the page's own gutter, so its inset is paid twice. On a
   narrow phone that left the weight and reps steppers too tight to show a three-digit
   number — reported as "the reps textbox becomes too small when superset on mobile". The
   card only gives up its own padding; the rows inside keep their spacing.
   The give-back runs to 404 px rather than 400, because it may not end before the full insets
   fit: at 401 px they snapped back to 16 + 14 + 14 per side and took 48 px off the row while the
   screen had gained one, so a plain row with an effort column in a superset in the list view —
   285 px of cells in a 281 px card — was 4, 3, 2 and 1 px wider than its card's content box at
   401–404 px and its done tick sat in the card's side padding. 405 px is the width where those
   285 px and the three full insets first add up to the screen, so that is where it ends. */
@media (max-width:404px){
  .ss-card{padding:10px 8px}
  /* The sets card nested in a superset card or a list unit pays a second inset, and in a superset
     in the list view a third; with an L/R row's set number, badge, two steppers, effort and tick
     it is the line that decides whether the numbers fit. 8 px each, and the superset card inside
     a unit keeps 4 (none below 360), so every set row has the same 256 px at 320 as in a plain
     card, and 296–304 at 368. */
  .wl-unit .card,.ss-card .card{padding-inline:8px}
  .wl-unit .ss-card{padding-inline:4px}
}
@media (max-width:359px){
  .wl-unit .ss-card{padding-inline:0}
}
.ss-hd{
  font-size:var(--fs-caption);font-weight:600;color:var(--acc-ink);margin-bottom:12px;
  text-align:center;display:flex;align-items:center;justify-content:center;gap:5px;
}
.ss-ex{position:relative}
.ss-amp{text-align:center;font-size:var(--fs-subhead);font-weight:600;color:var(--acc-ink);margin:14px 0 8px}

/* --- workout list view: every unit stacked, the current one outlined --- */
/* minmax(0, …): a grid's default `auto` track is at least as wide as its widest content, so a set
   row whose cells have floors (see .setrow .stp) would widen the whole unit past the screen and
   push the ticks off it. Capped, a row that does not fit overflows its own card instead. */
.workout-list{display:grid;grid-template-columns:minmax(0,1fr);gap:14px}
.wl-unit{
  border-radius:var(--r-lg);padding:14px 14px 4px;
  background:var(--surface-2);
}
/* scrolled to when the list opens (#224): clear the sticky header above it. Workout.jsx
   measures the header (--whdr-h on .workout-list, safe area included) because it grows when
   the session name wraps; the fallback is the height of a one-line header. */
.wl-unit{scroll-margin-top:calc(var(--whdr-h, var(--sat) + var(--conn) + 80px) + 16px)}
/* A superset is one unit, so finishing a member and moving to the next scrolls to that member's
   own row (Workout.jsx), not the unit: the row needs the same clearance under the sticky header,
   since scroll-margin does not inherit from the .wl-unit around it. Scoped to the list so Cards,
   which has no pinned header, is untouched. */
.workout-list .ss-ex,.workout-list .setrow,.workout-list .setrow-side{scroll-margin-top:calc(var(--whdr-h, var(--sat) + var(--conn) + 80px) + 16px)}
.wl-unit.cur{box-shadow:inset 0 0 0 1.5px var(--acc-line)}
.wl-hd{display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:10px}
.wl-summary{display:grid;gap:8px;padding-bottom:10px}
/* the folded unit is a button (a tap opens it again): full width, text where it always sat */
button.wl-summary{width:100%;padding:0 0 10px;text-align:start;border-radius:var(--r-sm)}

/* --- the chip per exercise at the top of a running workout (#323) --- */
/* One numbered chip per unit, filled from the bottom as far as its work sets are ticked (--f, 0 to 1,
   set by WorkoutChips): orange while it is under way, green once it is full. An orange outline
   says started, so the state reads without the colour. The current one has the accent ring. Every
   chip is the same height whatever its state, and the row scrolls sideways (.chips), so nothing
   here can move the page while you type. 28px chips with the strip's own padding keep the row at
   about the height of the line it replaces. */
.chips.wchips{gap:6px;padding:4px 5px 5px;margin-bottom:11px}   /* room for the current chip's ring: the strip clips; 11 + its 5px padding = 16px under the chips */
.whdr.stick .chips.wchips{margin-bottom:5px}   /* the pinned header's own 6px margin is the rest of the 16 */
.wchip{
  --ring:var(--sep);
  flex:none;position:relative;isolation:isolate;display:inline-flex;align-items:center;justify-content:center;gap:2px;overflow:hidden;   /* own stacking context: WebKit lets the scaling fill ignore the rounded clip otherwise */
  min-width:28px;height:28px;padding:0 8px;border-radius:99px;
  font-size:var(--fs-footnote);font-weight:600;font-variant-numeric:tabular-nums;color:var(--label-2);
  background:var(--surface);
}
/* The fill is a layer scaled from the bottom (transform only), the ring a layer above it. */
.wchip::before,.wchip::after{content:"";position:absolute;inset:0;pointer-events:none}
.wchip::before{background-color:rgba(255,159,10,0.45);background-color:color-mix(in srgb,var(--orange) 45%,var(--surface));transform:scaleY(var(--f,0));transform-origin:bottom;transition:transform 240ms cubic-bezier(0.23,1,0.32,1),background-color 200ms}
.wchip::after{border-radius:inherit;box-shadow:inset 0 0 0 1.5px var(--ring)}
.wchip>*{position:relative;z-index:1}
.wchip .icn{width:12px;height:12px}
.wchip:active{transform:scale(var(--press-scale-sm))}
.wchip.partial{--ring:var(--orange);color:var(--label)}
.wchip.done{--ring:transparent;color:var(--label)}
.wchip.done::before{background-color:var(--green);background-color:color-mix(in srgb,var(--green) 55%,var(--surface))}
.wchip.cur{--ring:transparent;box-shadow:0 0 0 2px var(--bg),0 0 0 3.5px var(--acc);color:var(--label)}
.wchip.partial.cur{--ring:var(--orange)}
@media (prefers-reduced-motion:reduce){.wchip::before{transition:background-color 200ms}}
/* part of the give-back above — one edge for all three insets of a row in the list view */
@media (max-width:404px){
  .wl-unit{padding:10px 8px 2px}
}

/* --- home: today's session row --- */
.today-row{
  display:flex;align-items:center;justify-content:space-between;gap:10px;
  margin-top:12px;padding:12px 14px;border-radius:var(--r);background:var(--surface-2);
  transition:background var(--fast);width:100%;text-align: start;cursor:pointer;
}
.today-row:active{background:var(--surface-3)}
/* The small line over a card's or row's title ("Today", "At the gym", "Recovery", "Running now") in
   sentence case and the readable grey, one rule for all of them: the check-in and recovery cards
   never had one, so "At the gym" / "Check in" rendered as two equal 17px titles. The rest-day line under the title is a subtitle, not a second title. */
.lbl2{font-size:var(--fs-footnote);color:var(--label-2);letter-spacing:var(--ls-small)}
.today-row .ss{font-size:var(--fs-footnote);line-height:1.3;color:var(--label-2);margin-top:2px}
.checkin-card .ttl{font-weight:500;font-size:var(--fs-body);line-height:1.25;letter-spacing:-.012em;margin-top:1px}
.today-row .ttl{
  /* As typed and as translated, never capitalised by CSS: it turned a routine called "Beine und
     Po" into "Beine Und Po (Erledigt)" and "iPhone workout" into "IPhone Workout" (QA 1.4.5). */
  font-weight:500;font-size:var(--fs-body);line-height:1.25;
  letter-spacing:-.012em;margin-top:2px;
  /* two lines before the ellipsis: "Leg Day — in progress" grows past one line in hu/tr/th/pt-BR */
  display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;text-overflow:ellipsis;
}

/* Below 360px the mini body map and the Start tag leave the name about 120px, so "Push Day"
   already wrapped in ru. The map is a nice-to-have there; the name is what the row is for. */
@media (max-width:359px){
  .today-row .bm-mini-wrap{display:none}
}

/* Only where a pointer really hovers — on a phone :hover sticks to the row after the tap.
   Lighter than :active, which goes all the way to --surface-3, so the two stay distinct. */
@media (hover:hover){
  .today-row:hover{background:var(--surface-3);background:color-mix(in srgb,var(--surface-2),var(--surface-3) 60%)}
  :root[data-theme="light"] .today-row:hover{background:var(--surface-3);background:color-mix(in srgb,var(--surface-2),var(--surface-3) 85%)}
}

/* --------------------------------------------------- desktop (≥1000px) --- */
.cols{display:block}
@media (min-width:1000px){
  #app{max-width:1080px;padding-top:calc(var(--conn) + 32px);padding-bottom:calc(128px + var(--sab))}
  .conn-row{max-width:640px}   /* the width of the .narrow pages below it */
  body.resting #app{padding-bottom:calc(220px + var(--sab))}
  body.no-tabbar #app{padding-bottom:calc(40px + var(--sab))}
  body.no-tabbar.resting #app{padding-bottom:calc(130px + var(--sab))}
  .workout-end-spacer{height:40px}
  .cols{display:grid;grid-template-columns:1fr 1fr;gap:14px;align-items:start}
  .cols>*{min-width:0}
  /* Two columns on the full-width pages (Library, History, Stats, Plan, Muscles). A .narrow page
     is a single 640px column and keeps its lists in one too. The #app in that selector is what
     lets it win: `.narrow .list` alone lost to `#app .list` on specificity, so Home, Workout,
     Admin and the rest showed their lists two-up on a computer. Sheets live in #modal-root,
     outside #app, and are one column at every width. */
  #app .list{display:grid;grid-template-columns:1fr 1fr;gap:8px}
  #modal-root .list,#app .narrow .list{display:flex;flex-direction:column}
  .narrow{max-width:640px;margin:0 auto}
  .tiles{grid-template-columns:repeat(4,1fr)}
  .cols .tiles,.center .tiles{grid-template-columns:1fr 1fr}   /* a 300px dialog has no room for four */
  #tabbar{
    left:50%;right:auto;bottom:16px;transform:translateX(-50%);width:520px;
    border:var(--hair) solid var(--sep-op);border-radius:var(--r-xl);
    padding:7px 10px 9px;box-shadow:0 12px 40px -10px rgba(0,0,0,.5);
  }
  #tabbar button.start{margin-top:-26px}
  .sheet{left:50%;right:auto;margin-left:-320px;width:640px;border-radius:var(--r-xl) var(--r-xl) 0 0}
  .center{width:340px}
  .center.wide{width:440px}
  #timer{left:50%;right:auto;margin-left:-260px;width:520px;bottom:112px}
  /* Back to top: at the end of the wide column, level with the floating tab bar and clear of it,
     so the page's own 128px at the bottom already keeps the last row out from under it. */
  #totop,body.resting #totop{inset-inline-end:max(16px,calc(50vw - 540px + var(--pad)));bottom:calc(20px + var(--sab))}
  body.totop-on #app{padding-bottom:calc(128px + var(--sab))}
  body.totop-on.resting #app{padding-bottom:calc(220px + var(--sab))}
  body.no-tabbar #timer{left:50%;right:auto;bottom:16px;border-radius:var(--r-xl);padding-bottom:10px;box-shadow:0 12px 40px -10px rgba(0,0,0,.5)}
  .exmedia img,.exmedia video{height:380px}
  .hm-wrap{display:flex;flex-direction:column;align-items:center}
}

/* ------------------------------------------------------- gym check-in -- */
/* Mobile-only feature (views/CheckIn.jsx): saved membership codes shown as QR, swiped
   through horizontally. The rail is a scroll-snap track — one card per viewport, no JS
   carousel — with a trailing "+" card to add another. */
.ci-rail{
  display:flex;gap:14px;overflow-x:auto;scroll-snap-type:x mandatory;
  -webkit-overflow-scrolling:touch;scrollbar-width:none;
  padding:4px 0 8px;margin:0 -16px;padding-left:16px;padding-right:16px;
}
.ci-rail::-webkit-scrollbar{display:none}
.ci-card{
  scroll-snap-align:center;flex:0 0 100%;box-sizing:border-box;
  background:var(--surface);border-radius:var(--r-xl);padding:22px 18px;
  display:flex;flex-direction:column;align-items:center;gap:14px;
  transition:transform var(--fast),box-shadow var(--fast),opacity var(--fast);
}
/* header row: edit — title — trash. The two icon buttons are equal fixed widths so the title,
   flexed between them, stays optically centered on the card no matter how long it is. */
.ci-card-hd{display:flex;align-items:center;gap:8px;width:100%}
.ci-card-btn{width:30px;height:30px;font-size:.875rem;flex:none}
.ci-card .ci-label{flex:1;min-width:0;font-size:1.1875rem;font-weight:600;letter-spacing:-.014em;text-align:center;overflow-wrap:anywhere}
.ci-card .ci-value{font-size:.875rem;color:var(--label-2);word-break:break-all;text-align:center;font-variant-numeric:tabular-nums}
/* reorder row under a card (only shown with >1 card): ◀ position ▶ to nudge the card one slot
   along the rail. A plain, reliable control — no drag gesture to fight the horizontal scroll. */
.ci-reorder{display:flex;align-items:center;justify-content:center;gap:14px;margin-top:2px}
.ci-reorder .ci-pos{font-size:var(--fs-footnote);color:var(--label-2);font-variant-numeric:tabular-nums;min-width:44px;text-align:center}
.ci-reorder .iconbtn:disabled{opacity:.3;pointer-events:none}
/* The QR itself: lean-qr paints 1 module per pixel, so scale it up with the browser's
   nearest-neighbour so every module stays a crisp square instead of a blurred blob. White
   quiet-zone padding is baked in by the renderer; the plate underneath just frames it. */
.nexd{display:flex;flex-direction:column;gap:12px;margin:4px 0 10px}
.nexd-note{margin:0 0 14px;line-height:var(--lh-small)}
.ci-qr-plate{background:#fff;border-radius:var(--r-lg);padding:16px}
/* Typing a code by hand, only after a scan or photo found nothing */
.ci-fallback{display:flex;align-items:center;flex-wrap:wrap;gap:4px 10px;margin:-4px 0 16px;padding:10px 12px;border-radius:12px;background:var(--surface-2);font-size:var(--fs-subhead);color:var(--label-2)}
.ci-fallback>span{flex:1 1 180px;min-width:0}
.ci-typedform{display:flex;flex-direction:column;gap:10px;margin:-4px 0 18px;padding:14px;border-radius:var(--r-card);background:var(--surface-2)}
.ci-typed-row{display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap}
.ci-typed-row .sect-t{margin:0}
.ci-typed-in{font:600 var(--fs-title3)/1.2 ui-monospace,SFMono-Regular,Menlo,monospace;letter-spacing:.06em;font-variant-numeric:tabular-nums}
.ci-typed-hint{min-height:1.3em;font-size:var(--fs-footnote);color:var(--label-2);line-height:var(--lh-small)}
.ci-typed-hint.bad{color:var(--red)}
.ci-typed-big{align-self:center;max-width:100%;box-sizing:border-box}
.ci-typed-big canvas{max-width:100%;height:auto}
.ci-typed-v{font:600 var(--fs-title2)/1.2 ui-monospace,SFMono-Regular,Menlo,monospace;letter-spacing:.08em;text-align:center;color:var(--label);overflow-wrap:anywhere}
.ci-typed-note{text-align:center}
.ci-typed-act{gap:8px;justify-content:flex-end;flex-wrap:wrap}
.ci-typed{display:flex;align-items:center;flex-wrap:wrap;gap:4px 8px;margin-top:10px;font-size:var(--fs-footnote);color:var(--label-2);text-align:start}
.ci-typed .icn{flex:none;color:var(--orange)}
.ci-typed>span{flex:1 1 160px;min-width:0}
.qr-canvas{display:block;image-rendering:pixelated;image-rendering:crisp-edges;transition:opacity var(--fast)}
/* the trailing add card — a big + on a dashed outline, same footprint as a real card */
.ci-add{
  scroll-snap-align:center;flex:0 0 100%;box-sizing:border-box;
  min-height:280px;border-radius:var(--r-xl);
  border:2px dashed var(--surface-3);background:none;color:var(--label-2);
  display:flex;flex-direction:column;align-items:center;justify-content:center;gap:10px;
}
.ci-add:active{transform:scale(var(--press-scale-card))}
.ci-add .icn{font-size:2.5rem;--icon-stroke:1.8}
.ci-add .ci-add-t{font-size:var(--fs-callout);font-weight:500}
/* dots under the rail — which card you're on. Purely a hint; the rail itself is the control. */
.ci-dots{display:flex;justify-content:center;gap:7px;margin-top:4px}
.ci-dot{width:7px;height:7px;border-radius:50%;background:var(--surface-3);transition:background var(--fast),transform var(--fast)}
.ci-dot.on{background:var(--acc);transform:scale(1.15)}
/* browser camera sheet (components/CameraScan.jsx): the video fills a portrait plate, a dashed
   square in the middle says "put the code here" — decoding reads the whole frame regardless. */
.cam-wrap{position:relative;width:100%;aspect-ratio:3/4;max-height:58vh;border-radius:var(--r-lg);overflow:hidden;background:#000}
.cam-wrap video{width:100%;height:100%;object-fit:cover;display:block}
.cam-frame{position:absolute;inset:0;margin:auto;width:62%;aspect-ratio:1;border:2px dashed rgba(255,255,255,.75);border-radius:14px;pointer-events:none}
/* ---------------------------------------------------------------- Plan -- */
/* Schedule | Routines (views/Plan.jsx). A settings-like page, one column at every width. */
.plan-views{margin-bottom:18px}
.plan-views button{min-height:34px;font-size:var(--fs-subhead)}
.plan .plan-mode .lrow-t{white-space:nowrap}
/* The control takes the rest of the row when it fits, and a full line of its own when it does
   not, rather than squeezing "Fixed Week" onto two lines. */
.plan-mode .seg-inline{flex:1 1 200px;min-width:0}
.plan-mode .seg-inline button{white-space:nowrap}
.plan-mode-locked{margin-inline-start:auto;text-align:end}
.plan-sec-h{margin:22px 0 8px;gap:8px;flex-wrap:wrap}
/* Long words (German "Hinzufügen") push the loop's buttons off a 320 px screen; they drop
   to their own line instead and stay on the trailing edge. */
.plan-sec-h>.plan-sec-acts{margin-inline-start:auto}
.plan-sec-h h4.sec{margin:0}
.plan-routines-bar{margin-top:0}
.plan-textbtn{color:var(--acc-ink);font-size:var(--fs-callout);padding:6px 4px;position:relative}
.plan-textbtn::before{content:'';position:absolute;inset:-6px}
.plan .sect-f{margin:0 0 4px}
.plan .list+.sect-f{padding-top:8px}
/* a weekday: short day name, the routine's glyph (a moon on a rest day), what is on it */
.plan-day-n{min-width:30px;flex:none;white-space:nowrap;font-size:var(--fs-subhead);font-weight:600;color:var(--label-2)}
.plan-day-n.today{color:var(--acc-ink)}
/* Arabic names the whole day: one column wide enough for the longest keeps the glyphs aligned */
[dir="rtl"] .plan-day-n{min-width:88px}
.item .lrow-i.rest{background:var(--surface-3);color:var(--label-2)}
/* the loop: a numbered position, lit when up next, a tick once done this round */
.plan-order{
  width:24px;height:24px;border-radius:50%;flex:none;display:grid;place-items:center;
  font-size:var(--fs-footnote);font-weight:600;color:var(--label-2);background:var(--surface-3);--icon-stroke:2.6;
}
.plan-order.next{background:var(--acc);color:var(--on-acc)}
.rotation-row.is-done .tt{color:var(--label-2)}
/* Edit mode, as on an iPhone: a red minus at the start, a handle at the end */
.plan-minus{
  width:24px;height:24px;border-radius:50%;flex:none;display:grid;place-items:center;
  background:var(--red);color:#fff;font-size:.875rem;--icon-stroke:2.6;position:relative;
}
.plan-minus::before{content:'';position:absolute;inset:-10px}
.plan-handle{
  flex:none;align-self:stretch;display:flex;align-items:center;padding:0 6px;margin:-10px -6px -10px 0;
  color:var(--label-3);font-size:1.125rem;cursor:grab;touch-action:none;user-select:none;-webkit-user-select:none;
}
.plan-handle:active{cursor:grabbing;color:var(--label-2)}
.plan [data-reorder-row]{transition:transform var(--fast) var(--ease)}
.plan-link{margin-top:24px}
.plan-empty{padding:28px 20px}
/* Stats: the card Plan links to clears the sticky banners when it is scrolled to */
#weekly-volume{scroll-margin-top:calc(var(--sat) + var(--conn) + 96px)}

/* ------------------------------------------------- duration wheel picker -- */
/* components/DurationWheel.jsx: two scroll-snap wheels under one highlight band. --dw-item is
   WHEEL_ITEM there. The band sits behind the rows; the rows fade and lean back toward the edges
   (painted from JS while scrolling), and the mask softens the top and bottom rows further. */
.dw{--dw-item:40px;position:relative;display:flex;justify-content:center;height:calc(var(--dw-item) * 5);
  margin:4px auto 16px;max-width:320px;user-select:none;-webkit-user-select:none;touch-action:pan-y}
.dw-band{position:absolute;inset-inline:6px;top:calc(var(--dw-item) * 2);height:var(--dw-item);border-radius:10px;
  background:var(--label-4);background:color-mix(in srgb,var(--label) 10%,transparent);pointer-events:none}
.dw-col{position:relative;flex:1;min-width:0;outline:none;border-radius:10px}
.dw-col:focus-visible::after{content:'';position:absolute;inset-inline:8px;top:calc(var(--dw-item) * 2);height:var(--dw-item);
  border-radius:10px;box-shadow:0 0 0 2px var(--acc);pointer-events:none}
.dw-scroll{height:100%;overflow-y:scroll;overflow-x:hidden;scroll-snap-type:y mandatory;overscroll-behavior:contain;
  -webkit-overflow-scrolling:touch;scrollbar-width:none;perspective:420px;
  -webkit-mask-image:linear-gradient(to bottom,transparent 0,#000 34%,#000 66%,transparent 100%);
  mask-image:linear-gradient(to bottom,transparent 0,#000 34%,#000 66%,transparent 100%)}
.dw-scroll::-webkit-scrollbar{display:none}
.dw-pad{height:calc(var(--dw-item) * 2)}
.dw-it{height:var(--dw-item);scroll-snap-align:center;display:flex;align-items:center;justify-content:flex-end;
  padding-inline-end:calc(50% + 2px);font-size:var(--fs-title2);font-variant-numeric:tabular-nums;color:var(--label-2);
  cursor:pointer;transform-origin:50% 50%;will-change:transform,opacity}
.dw-it.on{color:var(--label);font-weight:600}
.dw-it.out{color:var(--label-4)}
.dw-unit{position:absolute;top:calc(var(--dw-item) * 2);height:var(--dw-item);display:flex;align-items:center;
  inset-inline-start:calc(50% + 8px);font-size:var(--fs-body);font-weight:600;color:var(--label);pointer-events:none}
.dw-read{text-align:center;font-size:2.125rem;font-weight:700;letter-spacing:-.02em;font-variant-numeric:tabular-nums;margin:-4px 0 2px}
.dw-foot{text-align:center;margin:-6px 0 14px;line-height:1.4}
@media (hover:hover){.dw-it:hover{color:var(--label)}}

/* ------------------------------------------------------- Settings (v1.3.11) -- */
/* A sub-page's nav bar: the back button names where it goes, the title sits in the middle.
   The back column is at least as wide as its label ("Einstellungen" stays whole), and the two
   side columns share what is left equally, so the title is centred whenever it can be and moves
   over when the label needs the room. Only a label past half the screen is cut. */
.sp-nav{display:grid;grid-template-columns:minmax(max-content,1fr) minmax(0,max-content) minmax(0,1fr);align-items:center;column-gap:6px;
  min-height:44px;margin:4px -6px 10px}
.sp-back{display:inline-flex;align-items:center;gap:2px;color:var(--acc-ink);font-size:var(--fs-body);padding:6px;border-radius:10px;
  min-width:0;max-width:50vw;justify-self:start}
.sp-back span{white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.sp-back .icn{font-size:var(--fs-title2);--icon-stroke:2.2;flex:none}
/* A long title ("Alertas do temporizador", "Megjelenés és Kezdőlap") takes a second line rather
   than lose its end to an ellipsis next to a whole back label. */
.sp-title{text-align:center;font-weight:600;font-size:var(--fs-body);line-height:1.2;margin:0;overflow:hidden;overflow-wrap:anywhere;-webkit-hyphens:auto;hyphens:auto;
  display:-webkit-box;-webkit-box-orient:vertical;-webkit-line-clamp:2;line-clamp:2;text-wrap:balance}
.sp-root-title{font-size:var(--fs-large);line-height:var(--lh-tight);font-weight:700;letter-spacing:var(--ls-large);margin:2px 0 10px}
.sp-search{margin-bottom:18px}
/* the account card on top of the root: a big round avatar, the name, one line under it */
.lrow.sp-acct{padding-block:12px;gap:14px}
.sp-avatar{width:56px;height:56px;border-radius:50%;flex:none;display:grid;place-items:center;font-size:1.875rem;
  background:linear-gradient(160deg,var(--surface-3),var(--surface-2));color:var(--label-2)}
.sp-acct .lrow-t{font-size:1.1875rem;font-weight:600}
.sp-avatar.on{background:var(--acc-soft);color:var(--acc-ink);font-size:1.5rem;font-weight:700}
/* The profile picture (components/Avatar.jsx): a photo fills the circle, a built-in one sits on
   the accent's tint like the letter does. */
.sp-avatar{overflow:hidden;position:relative}
.sp-avatar.av-photo{background:var(--surface-2)}
.sp-avatar > img{width:100%;height:100%;object-fit:cover;display:block;-webkit-user-drag:none;user-select:none}
.sp-avatar.av-preset{font-size:1.75rem}
.sp-avatar.av-lg{width:96px;height:96px;font-size:2.625rem}
.sp-avatar.av-lg.av-preset{font-size:2.875rem}
.lrow.av-edit{justify-content:center;padding-block:16px 12px}
.av-edit-face{position:relative;border:0;padding:0;background:none;border-radius:50%;cursor:pointer;color:inherit;
  transition:transform var(--fast)}
.av-edit-face:active{transform:scale(var(--press-scale-sm))}
.av-edit-face:focus-visible{outline:2.5px solid var(--acc-ink);outline-offset:3px;border-radius:50%}
.av-edit-badge{position:absolute;right:-2px;bottom:-2px;width:30px;height:30px;border-radius:50%;display:grid;place-items:center;
  background:var(--acc);color:var(--on-acc);font-size:var(--fs-callout);box-shadow:0 0 0 3px var(--surface)}
.av-presets{display:grid;grid-template-columns:repeat(4,1fr);gap:10px;margin:6px 0 14px}
.av-preset{aspect-ratio:1;border-radius:50%;border:0;background:var(--acc-soft);color:var(--acc-ink);font-size:1.875rem;
  display:grid;place-items:center;cursor:pointer;transition:transform var(--fast),box-shadow var(--fast)}
.av-preset:active{transform:scale(var(--press-scale-sm))}
.av-preset.on{box-shadow:0 0 0 2.5px var(--acc)}
.av-preset:focus-visible{outline:2.5px solid var(--acc-ink);outline-offset:3px;border-radius:50%}
/* The crop: the picture under a round window, the corners dimmed. touch-action none: every
   finger here moves or zooms the picture, never the page or the sheet. */
.av-crop-hint{text-align:center;margin:-4px 0 12px}
.av-crop{position:relative;margin:0 auto 14px;border-radius:var(--r-lg);overflow:hidden;background:var(--surface-2);
  touch-action:none;cursor:grab;user-select:none;-webkit-user-select:none}
.av-crop:active{cursor:grabbing}
.av-crop.loading{animation:av-pulse 1.2s ease-in-out infinite alternate}
@keyframes av-pulse{from{opacity:.55}to{opacity:1}}
@media (prefers-reduced-motion:reduce){.av-crop.loading{animation:none}}
.av-crop-img{position:absolute;left:0;top:0;transform-origin:0 0;will-change:transform;pointer-events:none}
.av-crop-ring{position:absolute;inset:0;border-radius:50%;pointer-events:none;
  box-shadow:0 0 0 999px rgba(0,0,0,.52),inset 0 0 0 1.5px rgba(255,255,255,.75)}
.av-zoom{display:flex;align-items:center;gap:10px;margin:0 auto 16px;max-width:264px;color:var(--label-2);font-size:var(--fs-subhead)}
.av-zoom input{flex:1;accent-color:var(--acc)}
.sp-version{text-align:center;margin-top:4px;line-height:1.6}
/* The root rows' previews ("2:00 de descanso · Tarjetas", "Som · Vibração") are two or three facts, and a
   one-line ellipsis cut all but the first. They wrap instead, up to three lines, and never below
   their longest word (min-content, since overflow:hidden would make auto mean 0). On a phone there
   is no room beside the title for both: at 390px "Plan & schedule" broke over two lines because
   "Fixed Week · Mon" kept its width. So on every phone width the preview moves under the title,
   as the row's subtitle, in the secondary grey; a tablet or a desktop keeps it beside the title,
   where there is room (redesign 1.4.5, P10). */
.lrow.sp-root-row .lrow-v{white-space:normal;display:-webkit-box;-webkit-box-orient:vertical;-webkit-line-clamp:3;line-clamp:3;
  min-width:min-content;max-width:62%;line-height:1.25;text-wrap:balance}
@media (max-width:430px){
  .lrow.sp-root-row:has(.lrow-v){display:grid;grid-template-columns:auto minmax(0,1fr) auto;align-items:center;column-gap:12px;row-gap:1px}
  .lrow.sp-root-row:has(.lrow-v) .lrow-i{grid-column:1;grid-row:1 / span 2}
  .lrow.sp-root-row:has(.lrow-v) .lrow-m{grid-column:2;grid-row:1}
  .lrow.sp-root-row .lrow-v{grid-column:2;grid-row:2;min-width:0;max-width:none;text-align:start;font-size:var(--fs-subhead);-webkit-line-clamp:2;line-clamp:2}
  .lrow.sp-root-row:has(.lrow-v) .lrow-c{grid-column:3;grid-row:1 / span 2}
}
.lrow.dis .lrow-i,.lrow.dis .lrow-t,.lrow.dis .sw{opacity:.45}
/* a row a search result jumped to: a short accent wash that fades out */
.lrow.sp-flash,.btn.sp-flash{animation:spflash 1.8s ease}
@keyframes spflash{0%,45%{background:var(--acc-soft)}100%{background:transparent}}
.sp-empty{color:var(--label-2);text-align:center;padding:28px 12px;line-height:1.4}

/* ------------------------------------------------- Integrations (v1.4.4) -- */
/* A card is a settings row: the icon and words are one button (the detail sheet), the action a
   second one at the end, so the row holds no button inside a button. Flat like every settings
   page: no shadow, the section's own surface.
   Integrations pass (REVIEW.md, "## Integrations pass"): text roles instead of px (P1), the row's
   press on --press-fill (P13), pills and the problem line in the status inks with a plain colour
   before every color-mix, the sheets' actions as grouped rows with Disconnect last and red (P4/P6). */
.intg-intro{margin:-2px 4px 14px;padding:0;font-size:var(--fs-footnote);line-height:var(--lh-small);color:var(--label-2)}
/* Settings → Modules (views/Modules.jsx): the same quiet line on top as Integrations. A module row's
   description may take two lines and wraps rather than ellipsing; the switch stays centred on it. */
.modules-intro{margin:-2px 4px 14px;padding:0;font-size:var(--fs-footnote);line-height:var(--lh-small);color:var(--label-2);text-wrap:pretty}
.module-row .lrow-s{text-wrap:pretty}
.module-row .sw{flex:none;align-self:center}
.lrow.intg-card{padding:0;gap:0}
.intg-open{display:flex;align-items:center;gap:12px;flex:1;min-width:0;padding:11px 14px;text-align:start;color:inherit;background:none;border-radius:0;
  transition:background-color var(--fast) var(--ease)}
.intg-open:active{background:var(--press-fill)}
.intg-open .lrow-m{min-width:0}
.intg-act{flex:none;margin-inline-end:12px;min-height:32px}
/* A pill sits beside a value (app-screen rule): sentence case, a pale tint, its words in the ink of
   the same hue. The bare system green and orange were 2:1 as text in the light theme. */
.intg-pill{display:inline-flex;align-self:flex-start;margin-top:5px;padding:2px 8px;border-radius:99px;font-size:var(--fs-caption);font-weight:600;
  line-height:1.35;background:var(--surface-2);color:var(--label-2);white-space:nowrap}
.intg-pill.connected{background:rgba(48,209,88,.16);background:color-mix(in srgb,var(--green) 16%,transparent);color:var(--green-ink)}
.intg-pill.attention{background:rgba(255,159,10,.18);background:color-mix(in srgb,var(--orange) 18%,transparent);color:var(--orange-ink)}
.lrow-s .intg-pill{margin-inline-start:6px;margin-top:0;vertical-align:1px}
.intg-chips{display:flex;flex-wrap:wrap;gap:8px;padding:12px 14px}
.btn.intg-chip{background:var(--surface-2);color:var(--label);font-weight:500;min-height:32px}
.btn.intg-chip .icn{font-size:.875rem;color:var(--label-2)}
/* The sheets: one header (glyph, name, the state on the same line), a lead in the secondary grey,
   then the content, then the actions. */
.intg-head{display:flex;align-items:center;flex-wrap:wrap;gap:6px 10px;margin-bottom:10px}
.intg-head .intg-pill{margin-top:0;align-self:center}
.intg-head .intg-h{margin-bottom:0;min-width:0}
.intg-h{display:flex;align-items:center;gap:8px}
.intg-h>span{min-width:0;overflow-wrap:anywhere}
.intg-h .icn{flex:none;color:var(--acc-ink)}
.intg-lead{margin:0 0 14px;font-size:var(--fs-subhead);line-height:1.45;color:var(--label-2);text-wrap:pretty}
.intg-line{font-size:var(--fs-subhead);line-height:1.35}
.intg-url{font-family:ui-monospace,SFMono-Regular,Menlo,Consolas,monospace;font-size:var(--fs-caption);color:var(--label-2);overflow-wrap:anywhere}
.intg-secret{font-family:ui-monospace,SFMono-Regular,Menlo,Consolas,monospace;font-size:var(--fs-subhead);padding:12px 14px;margin-bottom:14px;
  background:var(--surface);border-radius:var(--r-sm);overflow-wrap:anywhere;user-select:all;-webkit-user-select:all}
.intg-btns{display:flex;flex-direction:column;gap:8px}
.intg-note{text-align:center;line-height:1.4;font-size:var(--fs-footnote);color:var(--label-dim);margin:4px 0 0}
/* What a card does: lines to read, a check in the green ink before each, no tile. */
.intg-does{list-style:none;margin:0;padding:6px 16px}
.intg-does li{display:flex;align-items:flex-start;gap:10px;padding-block:8px;font-size:var(--fs-subhead);line-height:1.35}
.intg-does li+li{border-top:var(--hair) solid var(--sep)}
.intg-does .icn{flex:none;font-size:var(--fs-body);margin-top:1px;color:var(--green-ink);--icon-stroke:2.2}
/* The sheets' quiet actions: one grouped list, glyphs in the accent ink (as the routine editor's,
   P4). The destructive one comes last, apart, red. */
.intg-acts{margin-bottom:22px}
.intg-acts .lrow+.lrow::before{inset-inline-start:46px}
.intg-end{margin-top:22px}
.intg-act-i{flex:none;font-size:var(--fs-title3);color:var(--acc-ink)}
.intg-end .intg-act-i{color:var(--red)}
.intg-hook .lrow-m{min-width:0}
/* the URL and the state: side by side when they fit, the pill flush under the URL when not */
.intg-hook .lrow-s{display:flex;flex-wrap:wrap;align-items:center;gap:4px 8px}
.intg-hook .lrow-s .intg-pill{margin:0}
.intg-log .lrow-t{display:flex;align-items:center;gap:8px}
.intg-log-i{flex:none;font-size:var(--fs-body)}
.intg-log .ok .intg-log-i{color:var(--green-ink)}
.intg-log .bad .intg-log-i{color:var(--orange-ink)}
.intg-log .lrow-s{padding-inline-start:25px}
.intg-facts .lrow-t{font-weight:600;font-size:var(--fs-subhead)}
/* The add form: a label you can see over each field, the problem right under the URL. */
.intg-field{display:flex;flex-direction:column;gap:6px;margin-bottom:14px}
.intg-label{font-size:var(--fs-footnote);font-weight:500;color:var(--label-2);padding-inline:4px}
.intg-problem{color:var(--red-ink);font-size:var(--fs-footnote);line-height:var(--lh-small);padding-inline:4px}
.intg-field .field[aria-invalid="true"]{box-shadow:inset 0 0 0 1.5px var(--red-ink)}
@media (max-width:360px){.intg-open{gap:10px;padding-inline:12px}.intg-act{margin-inline-end:10px;padding-inline:8px}}

/* ----------------------------------------------------------- RTL (Arabic) -- */
/* Directional icons flip: back chevrons point right, trailing chevrons point left. */
[dir="rtl"] [data-icon="chevronLeft"],
[dir="rtl"] [data-icon="chevronRight"]{transform:scaleX(-1)}
/* Segmented control: flex order reverses, so the sliding indicator moves the other way. */
[dir="rtl"] .seg-sel{transform:translateX(calc(-100% * var(--i)))}
/* Numbers and dates inside Arabic text still read left-to-right. */
[dir="rtl"] .num,[dir="rtl"] input[type="number"]{direction:ltr}
/* Superset edge stripe points at the inline start (the right, in RTL). */
[dir="rtl"] .item.in-ss,[dir="rtl"] .wd-ss{box-shadow:inset -3px 0 0 var(--acc)}
/* Slider: the thumb is offset from inline-start, which is the right edge in RTL, so the
   half-width centering shift points the other way. */
[dir="rtl"] .sld-knob{transform:translateX(50%)}
[dir="rtl"] .sld.dragging .sld-knob{transform:translateX(50%) scale(1.14)}
/* Switch: the knob rests at inline-start (the right, in RTL), so "on" travels the other
   way — the physical +20px would push it out of the track. */
[dir="rtl"] .sw.on .knob{transform:translateX(-20px)}
[dir="rtl"] .sw.on:active .knob{transform:translateX(-16px)}
/* Chronological grids keep their left-to-right order: heatmap weeks and calendar
   weekdays would otherwise mirror. */
[dir="rtl"] .hm-wrap,[dir="rtl"] .cal-grid{direction:ltr}
/* A line chart is drawn left to right (time runs that way, the y axis sits on the left). Its SVG
   text anchors would flip with the page: the tick labels slid into the plot and the "↑ Harder"
   hint went off the left edge (full QA 146, Persian). */
[dir="rtl"] .chart-i svg{direction:ltr}
/* Tight tracking is tuned for Latin; Arabic is a connected script and gets none. */
[dir="rtl"] *{letter-spacing:0}
.exfix-link{display:inline-flex;align-items:center;gap:5px;margin:14px 0 4px;color:var(--label-3);text-decoration:none}
.list .similar-label{margin:16px 2px 6px;grid-column:1/-1}

/* The edge swipe back (lib/edge-swipe-back.js): the page follows the finger, the one it goes
   back to slides in underneath with a shade over it. The sliding page's own ground reaches the
   screen's edges (--eb-*: how far #app's padding and margins leave it short of them). */
.edge-back-shade{position:fixed;inset:0;background:#000;opacity:.35;pointer-events:none;z-index:1}
.edge-back-page{position:relative;z-index:2;will-change:transform}
.edge-back-page::before{
  content:'';position:absolute;z-index:-1;pointer-events:none;background:var(--bg);
  top:calc(-1 * var(--eb-t,0px));bottom:calc(-1 * var(--eb-b,0px));
  left:calc(-1 * var(--eb-l,0px));right:calc(-1 * var(--eb-r,0px));
  box-shadow:0 0 28px rgba(0,0,0,.28);
}

/* Gym reminder (#614, views/GymReminder.jsx; redrawn again in 1.4.4 to work like Apple Maps).
   Plain grouped rows everywhere; a switched-off gym's row fades but stays readable. */
.gym-row .lrow-s{overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.gym-row .lrow-m{min-width:0}
.gym-row.off .lrow-i,.gym-row.off .lrow-m{opacity:.5}
.gym-add-row .lrow-t{color:var(--acc-ink)}
/* The search: the app's own search field (.searchf, as in Settings and the Library). */
.gym-find-bar{margin:0 0 6px}
.gym-find-note{font-size:var(--fs-caption);color:var(--label-2);line-height:1.35;margin:0 4px 14px}
.gym-hit .lrow-m{min-width:0}
.gym-hit .lrow-t{font-weight:600;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.gym-hit .lrow-s{overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.gym-hit.busy{opacity:.55}
.gym-hit-none .lrow-t{font-size:var(--fs-subhead);color:var(--label-2)}
/* The editor's map: a rounded card about 40% of the screen, the pin fixed in the middle while the
   map moves under it. The pin lifts a little while you drag. */
.gmap{position:relative;height:clamp(200px,40dvh,380px);border-radius:var(--r-card);overflow:hidden;background:var(--surface-2);isolation:isolate}
.gym-map{position:absolute;inset:0;z-index:0;background:var(--surface-2)}
:root:not([data-theme="light"]) .gym-map .leaflet-tile-pane{filter:invert(1) hue-rotate(180deg) brightness(.92) contrast(.88) saturate(.7)}
.gym-map.leaflet-container{font:inherit}
.gym-map.leaflet-container .leaflet-control-attribution{font-size:.625rem;line-height:1.5;background:var(--surface);color:var(--label-2);opacity:.9;border-radius:8px 0 0 0;padding:1px 7px}
.gym-map.leaflet-container .leaflet-control-attribution a{color:var(--label)}
.gym-radius{stroke:var(--acc);fill:var(--acc);fill-opacity:.14;stroke-width:2}
.gmap-pin{position:absolute;z-index:1000;left:50%;top:50%;width:30px;height:30px;margin:-30px 0 0 -15px;pointer-events:none;transition:transform var(--fast) var(--ease)}
.gmap-pin>span{position:absolute;inset:0;border-radius:50% 50% 50% 0;background:var(--acc);transform:rotate(-45deg);box-shadow:0 3px 8px rgba(0,0,0,.35);border:3px solid #fff}
.gmap-pin>span::after{content:'';position:absolute;inset:7px;border-radius:50%;background:#fff}
.gmap-pin::after{content:'';position:absolute;left:50%;bottom:-3px;width:8px;height:4px;margin-left:-4px;border-radius:50%;background:rgba(0,0,0,.35);transition:transform var(--fast) var(--ease)}
.gmap.moving .gmap-pin{transform:translateY(-8px)}
.gmap.moving .gmap-pin::after{transform:translateY(8px) scale(1.4)}
@media (prefers-reduced-motion:reduce){.gmap-pin,.gmap-pin::after{transition:none}}
.gmap-locate{position:absolute;z-index:1000;top:10px;inset-inline-end:10px;width:40px;height:40px;display:grid;place-items:center;border-radius:10px;background:var(--surface);color:var(--acc-ink);font-size:1.1875rem;box-shadow:0 1px 6px rgba(0,0,0,.25);cursor:pointer}
.gmap-locate:active{background:var(--surface-2)}
.gmap-locate:disabled{opacity:.6}
.gmap-hint{display:flex;flex-direction:column;gap:2px;margin:0 4px 20px}
.gmap-addr{color:var(--label);font-size:var(--fs-subhead)}
/* Rows with their own text input, like iOS's: the label on the start, the text on the end. */
.gym-in-row{cursor:text}
.lrow-in{flex:1 1 60%;min-width:0;background:none;border:0;outline:none;padding:0;font:inherit;font-size:var(--fs-body);letter-spacing:-.012em;color:var(--label);text-align:end}
.lrow-in::placeholder{color:var(--label-3)}
.lrow-in.full{text-align:start}
.gym-radius{padding-block:8px}
.gym-radius .seg{flex:1}
.gym-size{display:flex;flex-direction:column;align-items:center;line-height:1.15}
.gym-size b{font-weight:inherit}
.gym-size small{font-size:var(--fs-caption2);color:var(--label-2);font-variant-numeric:tabular-nums}
.gym-radius .seg button{min-height:42px}
.gym-actions{display:flex;flex-direction:column;gap:10px;margin:0 0 22px}
.gym-remove{justify-content:center}
.gym-remove .lrow-m{flex:none;align-items:center}
.youtube-video{width:100%;min-width:0;margin:8px 0}
.youtube-video iframe{display:block;width:100%;min-height:200px;aspect-ratio:16/9;border:0;border-radius:12px;background:#000}
.youtube-actions{display:flex;justify-content:space-between;gap:8px;margin-top:8px}
.youtube-actions .btn{min-height:44px}

/* Your year in openGym: Home's December card (components/WrappedEntry.jsx). The stories' own
   styles load with them (components/Wrapped.css). */
.wr-home{position:relative;overflow:hidden;background:var(--surface);background:linear-gradient(135deg,color-mix(in srgb,var(--acc) 24%,var(--surface)),var(--surface) 72%)}
.wr-home>.btn{margin-top:12px}
.stp .val .stp-word{font-weight:600;min-width:2.5em;text-align:center;display:inline-block}

/* ------------------------------------------------- 1.4.5 insight cards -- */
/* Weekly sets per muscle (components/WeeklySets.jsx), strength levels (StrengthLevel.jsx) and the
   week/month recap (Recap.jsx). Folded in from insights.css in the 1.4.5 features pass, on the
   shared tokens: text roles, the status inks, rows that divide with the list's hairline rule
   (between rows only, never above the first), 44px rows for what is tapped. */

/* Stats redesign: the one bar system (components/StatBars.jsx). Every list of amounts on Stats is a
   .sbar-row: the name, a track with the fill, an optional target band and an optional plan tick,
   and the value with tabular figures at the end. Fill colours by tone: grey for what supports the
   screen and for room left under a range, the green ink in range, the orange ink past it (the
   1.4.5 features pass's inks, 4.5:1 in both themes); never a colour without the figure beside it.
   Rows divide with the list's hairline, between rows only. */
.sbar-list{display:flex;flex-direction:column}
.sbar-row{display:grid;grid-template-columns:minmax(0,1fr) 30% minmax(6.5em,max-content);align-items:center;column-gap:10px;min-height:36px;padding:5px 0}
.sbar-row+.sbar-row{border-top:var(--hair) solid var(--sep)}
.sbar-row.tap{min-height:44px;margin-inline:-6px;padding-inline:6px;border-radius:8px;cursor:pointer;transition:background-color var(--fast) var(--ease)}
.sbar-row.tap:active{background:var(--press-fill)}
.sbar-n{min-width:0;font-size:var(--fs-subhead);line-height:var(--lh-small);overflow-wrap:break-word}
.sbar-row.on .sbar-n{font-weight:600}
.sbar-t{position:relative;height:8px;border-radius:4px;background:var(--surface-2)}
.sbar-f{position:absolute;inset-block:0;inset-inline-start:0;border-radius:4px;background:var(--label-2)}
.sbar-band{position:absolute;inset-block:0;background:rgba(48,209,88,.22);background:color-mix(in srgb,var(--green-ink) 22%,transparent)}
:root[data-theme="light"] .sbar-band{background:rgba(26,127,55,.18);background:color-mix(in srgb,var(--green-ink) 18%,transparent)}
.sbar-row:has(.sbar-band) .sbar-f{inset-block:2px;border-radius:3px}
.sbar-tick{position:absolute;inset-block:-3px;width:2px;border-radius:1px;background:var(--label)}
.sbar-row.acc .sbar-f{background:var(--acc)}
.sbar-row.in .sbar-f{background:var(--green-ink)}
.sbar-row.above .sbar-f{background:var(--orange-ink)}
.sbar-v{font-size:var(--fs-subhead);line-height:var(--lh-small);font-variant-numeric:tabular-nums;text-align:end;white-space:nowrap;color:var(--label)}
.sbar-v b{font-weight:600}
.sbar-of{color:var(--label-2)}
/* a two-line row: the name with a small tag, then a footnote line (Strength's exercises) */
.sbar-2l .sbar-n{display:flex;flex-direction:column;gap:1px}
.sbar-l1{display:flex;align-items:baseline;gap:6px;min-width:0}
.sbar-l1>span:first-child{min-width:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.sbar-tag{flex:none;font-size:var(--fs-caption2);color:var(--label-dim)}
.sbar-l2{display:block;font-size:var(--fs-footnote);line-height:var(--lh-small);color:var(--label-2);font-weight:400;white-space:normal}
.sbar-find{display:flex;justify-content:flex-end;margin-top:6px}
.sbar-list+.btn,.sbar-find+.btn,.slevel-row+.btn{margin-top:6px}
/* A phone narrower than about 400px has no room for name, bar and figure on one line: the name and
   the figure share the first line and the bar runs the full width under them, so no name is ever
   broken inside a word ("Should / ers") and every bar still starts on the same edge. */
@media (max-width:400px){
  .sbar-row{grid-template-columns:minmax(0,1fr) auto;grid-template-areas:"n v" "t t";row-gap:5px;padding:7px 0}
  .sbar-n{grid-area:n}
  .sbar-v{grid-area:v}
  .sbar-t{grid-area:t}
}
/* One legend style: the swatch is the mark it explains, scaled down. */
.slegend{display:flex;flex-wrap:wrap;align-items:center;gap:4px 14px;margin:8px 0 0;padding:0;list-style:none;font-size:var(--fs-footnote);line-height:var(--lh-small);color:var(--label-2)}
.slegend li{display:inline-flex;align-items:center;gap:6px;min-width:0}
.slegend li.muted{color:var(--label-dim)}
.slegend-m{flex:none;width:10px;height:10px;border-radius:3px;background:var(--m,var(--label-2))}
.slegend-m.band{width:14px;height:8px;border-radius:2px;background:rgba(48,209,88,.22);background:color-mix(in srgb,var(--green-ink) 22%,transparent)}
:root[data-theme="light"] .slegend-m.band{background:rgba(26,127,55,.18);background:color-mix(in srgb,var(--green-ink) 18%,transparent)}
.slegend-m.tick{width:2px;height:12px;border-radius:1px;background:var(--label)}
.slegend-m.dot{width:8px;height:8px;border-radius:50%}
.slegend-v{color:var(--label);font-variant-numeric:tabular-nums;white-space:nowrap}
/* a share of a whole: one bar, 2px seams, its legend as a two-column key with the figures */
.sstack-bar{display:flex;gap:2px;height:14px;border-radius:4px;overflow:hidden;background:var(--surface-2)}
.sstack-bar>span{min-width:2px}
.sstack-legend{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:6px 16px;margin-top:10px}
.sstack-legend .slegend-v{margin-inline-start:auto}

/* The Muscles card: one line of controls, the week or the period's note, the map, the bars, the key. */
.mus-ctl{display:flex;flex-wrap:wrap;align-items:center;gap:8px;margin-bottom:8px}
.mus-ctl>.seg{flex:1 1 150px;margin:0;min-width:0}
.mus-ctl>.seg button span{white-space:nowrap}
.mus-ctl>.menu-btn{flex:none;margin-inline-start:auto}
.mus-week{display:flex;align-items:center;justify-content:space-between;gap:8px;margin:0 0 4px}
.mus-week .small{font-weight:600}
.mus-cap{margin:2px 0 8px;min-height:28px}
.mus-hard.on{color:var(--gold-ink)}
.mus-key{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:4px 8px;margin-top:8px}
.mus-key .slegend{margin:0}
.mus-miss{display:flex;align-items:center;gap:8px;width:100%;min-height:44px;margin-top:8px;padding:0;border:0;border-top:var(--hair) solid var(--sep);background:none;color:var(--label-2);font:inherit;font-size:var(--fs-footnote);text-align:start;cursor:pointer;transition:background-color var(--fast) var(--ease)}
.mus-miss:active{background:var(--press-fill)}
.mus-miss>span:first-child{flex:1;min-width:0}
.mus-miss-n{color:var(--label);font-variant-numeric:tabular-nums}
.mus-miss .chev{flex:none}
.mus-miss+.mchips{margin:2px 0 4px}
/* the map a size smaller here than on its own: the bars under it carry the figures */
.muscles-card .bm-v{max-height:min(30vh,200px)}

/* the Home line under the streak: a row in the card, 44px, filling on a press */
.wsets-home{display:flex;align-items:center;gap:8px;width:100%;min-height:44px;margin-top:8px;padding:6px 0;border:0;border-top:var(--hair) solid var(--sep);
  background:none;color:var(--label-2);font:inherit;font-size:var(--fs-footnote);line-height:var(--lh-small);text-align:start;cursor:pointer;transition:background var(--fast)}
.wsets-home:active{background:var(--press-fill)}
/* Motivation off (Settings → Modules): the line is a card of its own, no streak above to divide from. */
.wsets-solo{padding-block:6px}
.wsets-solo .wsets-home{margin-top:0;border-top:0}
.wsets-home .icn:first-child{color:var(--green-ink);flex:none}
.wsets-home span{flex:1;min-width:0}
/* the ranges sheet: the name, then low and high; the steppers go under the name when the two
   do not fit beside it (a 320px phone, a long name, a large text size) */
.wsets-edit{display:flex;align-items:center;flex-wrap:wrap;gap:6px 8px;padding:8px 0}
.wsets-edit+.wsets-edit{border-top:var(--hair) solid var(--sep)}
.wsets-edit-n{flex:1 1 5.5em;min-width:0;font-weight:500;overflow-wrap:break-word}
.wsets-edit-r{flex:none;display:flex;align-items:center;gap:6px;margin-inline-start:auto}
.wsets-edit-r .stp{flex:none;width:108px}

/* Strength level: five steps, the reached ones in the accent's ink (a bar that carries meaning
   keeps 3:1, as the streak's do). */
.slevel-name{font-size:var(--fs-title3);font-weight:600;line-height:var(--lh-title);letter-spacing:var(--ls-title)}
.slevel-bar{display:grid;grid-template-columns:repeat(5,1fr);gap:3px;margin:6px 0}
.slevel-bar span{height:6px;border-radius:3px;background:var(--surface-2)}
.slevel-bar span.on{background:var(--acc-ink)}
/* the Stats card: one line a lift (stats redesign): the lift, then its level and ratio at the end
   of the line; on a narrow phone or a long name the level wraps under it, never cut. */
.slevel-row{display:flex;align-items:baseline;flex-wrap:wrap;gap:2px 12px;padding:9px 0}
.slevel-row+.slevel-row{border-top:var(--hair) solid var(--sep)}
.slevel-ex{flex:1 1 9em;font-size:var(--fs-subhead);font-weight:500;min-width:0;overflow-wrap:break-word}
.slevel-meta{flex:none;margin-inline-start:auto;font-size:var(--fs-footnote);line-height:var(--lh-small);color:var(--label-2);font-variant-numeric:tabular-nums}
.slevel-meta b{color:var(--label);font-weight:600}
.slevel-src{margin-top:8px}
.slevel-about{padding:0;border:0;background:none;color:var(--acc-ink);font:inherit;cursor:pointer;text-decoration:underline;text-underline-offset:2px}
/* About you: a field's label over it, the "not set" hint on one line with its icon */
.about-lbl{margin:0 0 6px;font-size:var(--fs-footnote);line-height:var(--lh-small);color:var(--label-2)}
.about-hint{display:flex;align-items:center;gap:5px;margin-top:6px}
.about-hint .icn{flex:none}
.stp.unset .num{color:var(--label-3)}

/* Your week / Your month: four tiles in the sheet. The figure is a display size in a fixed box. */
.recap-tiles{display:grid;grid-template-columns:1fr 1fr;gap:8px;margin:12px 0}
.recap-tile{padding:12px;border-radius:var(--r-card);background:var(--surface-2);min-width:0}
.recap-v{font-size:1.5rem;font-weight:700;letter-spacing:-.02em;line-height:1.2;font-variant-numeric:tabular-nums;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.recap-most{display:flex;align-items:center;gap:6px;margin:4px 0 16px}
.recap-most .icn{flex:none}

/* Home's week countdown under the strip (#753) */
.wkleft{margin:6px 0 2px;text-align:center}
.wkleft.done{color:var(--green-ink)}

/* ------------------------------------------------------ stats redesign -- */
/* The headline numbers as one divided card (app screens: KPIs are type, not tiles): three across,
   the lifetime total under them at full width. */
.kpis{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));margin-bottom:12px;background:var(--surface);border-radius:var(--r-card)}
/* Two across when the Body module is off (Settings → Modules): no Weight 30d, no empty third. */
.kpis.two{grid-template-columns:repeat(2,minmax(0,1fr))}
.kpis .tile{background:none;border-radius:0;padding:12px 14px;min-width:0;position:relative}
.kpis .tile+.tile{border-inline-start:var(--hair) solid var(--sep)}
.kpis .tile.wide{grid-column:1 / -1;border-inline-start:0;border-top:var(--hair) solid var(--sep)}
.kpis .tile .l{font-size:var(--fs-footnote);line-height:var(--lh-small);color:var(--label-2);overflow-wrap:break-word}
.kpis .tile .v{font-size:var(--fs-title2);margin-top:2px;overflow-wrap:anywhere}
/* A card folded to one line (Challenges on Stats): the whole line is the button, 44px or more. */
.card-fold{display:flex;align-items:center;gap:10px;width:100%;min-height:44px;margin:-4px 0;padding:0;border:0;background:none;color:inherit;font:inherit;text-align:start;cursor:pointer}
.card-fold-t{flex:1;display:flex;flex-direction:column;gap:2px;min-width:0}
.card-fold-k{font-size:var(--fs-footnote);line-height:var(--lh-small);color:var(--label-2)}
.card-fold-s{font-size:var(--fs-body);font-weight:600;line-height:1.25;overflow-wrap:break-word}
.card-fold .chev{flex:none;color:var(--label-2)}
.card-fold-b{margin-top:14px}
/* Exercise progress: what to chart as one inset group, the caption, a day a row. */
.card .ex-pick{background:var(--surface-2);margin-bottom:10px}
.ex-pick .lrow-stack-value .lrow-v{white-space:normal;overflow-wrap:break-word}
.ex-cap{margin-top:8px;line-height:var(--lh-small)}
.ex-cap b{font-weight:600}
.ex-note{margin-top:4px;line-height:var(--lh-small)}
.ex-legend{margin-top:6px}
.ex-days{margin-top:10px}
.ex-day{display:grid;grid-template-columns:auto minmax(0,1fr) 4.2em;align-items:center;gap:10px;min-height:44px;margin-inline:-6px;padding:4px 6px;border-radius:8px;cursor:pointer;transition:background-color var(--fast) var(--ease)}
.ex-day+.ex-day{border-top:var(--hair) solid var(--sep)}
.ex-day:active{background:var(--press-fill)}
.ex-day-d{font-size:var(--fs-footnote);color:var(--label-2);white-space:nowrap}
.ex-day-s{font-size:var(--fs-subhead);text-align:end;font-variant-numeric:tabular-nums;overflow-wrap:anywhere}
.ex-day-e{text-align:end}
/* effort on a day: a dot as full as the chart's (fuller = less left in the tank) and its number */
.ex-eff{display:inline-flex;align-items:center;gap:4px;font-size:var(--fs-caption);color:var(--label-2);white-space:nowrap}
.ex-eff::before{content:"";flex:none;width:7px;height:7px;border-radius:50%;background:var(--gold-ink);opacity:calc(.3 + var(--m, 1) * .7)}
/* Effort: the average leads, the share of hard sets is its sentence */
.effort-head{display:flex;align-items:baseline;flex-wrap:wrap;gap:4px 8px}
.effort-sub{margin-top:4px;line-height:var(--lh-small)}
.effort-sub b{font-weight:600}
.effort-off{margin-top:4px;color:var(--gold-ink)}
.effort-foot{margin-top:12px;line-height:var(--lh-small)}
.card h2 .dim{text-transform:none;letter-spacing:0}
.stats-list-h{margin-bottom:10px}
.stats-links{margin-bottom:12px}
.effort-card h4.sec{margin:16px 0 6px;padding:0}
/* A phone under 360px: three cells of about 90px; the figure a step smaller so "-1.6 kg" stays on
   one line (it broke as "-1.6 / kg" at 320). */
@media (max-width:360px){
  .kpis .tile{padding:10px 11px}
  .kpis .tile .v{font-size:var(--fs-title3)}
}

/* Settings → Sound, a sound of one's own (components/OwnSounds.jsx): the row is two buttons, the
   pick (everything but the bin) and the bin. */
.own-snd{padding-block:6px}
.own-snd-pick{display:flex;align-items:center;gap:12px;flex:1;min-width:0;min-height:34px;padding:0;border:0;background:none;color:inherit;font:inherit;text-align:start;cursor:pointer}
.own-snd-pick:active{opacity:.7}
.own-snd-pick:focus-visible{outline:2px solid var(--acc);outline-offset:2px;border-radius:8px}

/* ---------------------------------------------------------- trainer -- */
/* The trainer dashboard (views/Trainer.jsx, components/TrainerMember.jsx) and the member's inbox
   in Trainer & gym. One idea carries it: each person is a row you can read without opening it,
   with this week as dots on the right (filled done, ring still planned). Everything else stays
   quiet on the app's own grouped surfaces. On a wide screen the list and the person sit side by side. */
@media (min-width:1000px){#app:has(.tr-dash.wide){max-width:1180px}}
.tr-dash.wide{display:grid;grid-template-columns:minmax(340px,400px) 1fr;gap:28px;align-items:start}
.tr-dash.wide .tr-col-r{position:sticky;top:calc(var(--sat) + 12px);max-height:calc(100dvh - var(--sat) - 24px);overflow:auto;padding-bottom:24px;scrollbar-width:thin}
.tr-switch{margin:4px 0 14px}
.tr-pad{padding:12px 4px}
.tr-controls{display:flex;gap:10px;align-items:center;margin:10px 0 14px}
.tr-controls .tr-filter{flex:1;min-width:0}
.tr-rows{display:flex;flex-direction:column;background:var(--surface);border-radius:var(--r-card);overflow:hidden}
.tr-rows:empty{display:none}
.tr-row{display:flex;align-items:center;gap:6px;padding-inline-start:10px;position:relative}
.tr-row+.tr-row::before{content:'';position:absolute;top:0;inset-inline:62px 0;border-top:var(--hair) solid var(--sep)}
.tr-row>.chk{flex:none}
.tr-row-b{flex:1;min-width:0;display:flex;align-items:center;gap:12px;padding:12px 14px 12px 4px;background:none;border:0;color:inherit;font:inherit;text-align:start;cursor:pointer;
  -webkit-user-select:none;user-select:none;-webkit-touch-callout:none;transition:background var(--fast) var(--ease);border-radius:10px}
.tr-row-b:active{background:var(--press-fill)}
.tr-row-b:disabled{cursor:default;opacity:.62}
.tr-row-b:disabled:active{background:none}
.tr-row.cur .tr-row-b{background:var(--acc-soft)}
.tr-row.paused .tr-av{filter:grayscale(1);opacity:.6}
.tr-row-m{flex:1;min-width:0;display:flex;flex-direction:column;gap:2px}
.tr-row-t{font-size:var(--fs-body);font-weight:600;letter-spacing:var(--ls-body);line-height:var(--lh-title);display:flex;gap:8px;align-items:baseline;min-width:0;overflow-wrap:anywhere}
.tr-row-g{font-size:var(--fs-caption);font-weight:500;color:var(--label-2);white-space:nowrap}
.tr-row-s{font-size:var(--fs-footnote);line-height:var(--lh-small);color:var(--label-2)}
.tr-row-c{flex:none;color:var(--label-3);font-size:var(--fs-footnote)}
.tr-av{flex:none;display:inline-grid;place-items:center;width:40px;height:40px;border-radius:50%;font-weight:650;letter-spacing:.01em;
  color:var(--tint);background:var(--surface-2);background:color-mix(in srgb,var(--tint) 18%,transparent)}
.tr-dots{flex:none;display:inline-flex;gap:4px;align-items:center}
.tr-dots i{width:8px;height:8px;border-radius:50%;box-shadow:inset 0 0 0 1.5px var(--label-3)}
.tr-dots i.on{background:var(--acc);box-shadow:none}
.tr-flags{display:flex;flex-wrap:wrap;gap:5px;margin-top:4px}
.tr-flags-wide{margin:-4px 0 14px}
.tr-pill{display:inline-flex;align-items:center;gap:4px;padding:2px 8px 2px 6px;border-radius:99px;font-size:var(--fs-caption);font-weight:500;line-height:1.5;
  color:var(--pill);background:var(--surface-2);background:color-mix(in srgb,var(--pill) 14%,transparent)}
.tr-pill .icn{font-size:var(--fs-caption2)}
.tr-pill.good{--pill:var(--green)}
.tr-pill.warn{--pill:var(--orange)}
.tr-pill.info{--pill:var(--blue)}
.tr-bulk{position:sticky;bottom:calc(96px + var(--sab));z-index:5;display:flex;align-items:center;justify-content:space-between;gap:12px;margin-top:14px;padding:10px 10px 10px 16px;
  border-radius:var(--r-lg);background:var(--bg-el);background:color-mix(in srgb,var(--bg-el) 82%,transparent);backdrop-filter:blur(20px) saturate(170%);-webkit-backdrop-filter:blur(20px) saturate(170%);
  box-shadow:0 8px 30px rgba(0,0,0,.28),inset 0 0 0 var(--hair) var(--raised-line);font-weight:600}
.tr-hello{display:flex;flex-direction:column;align-items:center;text-align:center;gap:12px;padding:28px 18px 32px;background:var(--surface);border-radius:var(--r-card)}
.tr-hello>.icn{font-size:2.125rem;color:var(--acc-ink)}
.tr-hello p{color:var(--label-2);max-width:32ch;text-wrap:balance;line-height:var(--lh-small)}
.tr-hello .btn{width:auto}
.tr-empty{color:var(--label-2);font-size:var(--fs-subhead);padding:14px 4px;line-height:var(--lh-small)}
.tr-req{gap:10px}
.tr-req .btn{flex:none}
.tr-add{display:flex;gap:8px;padding:10px 12px}
.tr-add .field,.tr-add input{flex:1;min-width:0}
.tr-chips{display:flex;gap:6px;flex-wrap:wrap;margin:10px 0 12px}
.tr-placeholder{display:grid;place-items:center;gap:10px;text-align:center;padding:90px 30px;color:var(--label-3)}
.tr-placeholder .icn{font-size:2.75rem}
.tr-placeholder p{max-width:34ch;color:var(--label-2);text-wrap:balance}

/* one member */
.tr-detail{padding-bottom:12px}
.tr-dh{display:flex;align-items:center;gap:14px;margin:8px 0 16px}
.tr-dh h2{font-size:var(--fs-title2);font-weight:700;letter-spacing:var(--ls-title);line-height:var(--lh-title);overflow-wrap:anywhere}
.tr-dh .sub{color:var(--label-2);font-size:var(--fs-subhead);margin-top:2px}
.tr-dh-t{min-width:0}
.tr-back{flex:none;margin-inline-end:-4px}
.tr-tabs{margin-bottom:16px}
.tr-pane{display:flex;flex-direction:column;gap:12px}
.tr-pane>.btn{margin-top:2px}
.tr-tiles{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}
@media (min-width:640px){.tr-tiles{grid-template-columns:repeat(4,minmax(0,1fr))}}
.tr-tile{background:var(--surface);border-radius:var(--r-card);padding:12px 14px;min-width:0}
.tr-tile-l{font-size:var(--fs-footnote);color:var(--label-2)}
.tr-tile-v{font-size:var(--fs-title3);font-weight:650;letter-spacing:var(--ls-title);margin-top:2px;font-variant-numeric:tabular-nums;overflow-wrap:anywhere}
.tr-tile-s{font-size:var(--fs-caption);color:var(--label-2);line-height:var(--lh-small)}
.tr-card{background:var(--surface);border-radius:var(--r-card);padding:14px}
.tr-card-t{font-size:var(--fs-subhead);font-weight:600;margin-bottom:10px;letter-spacing:var(--ls-small)}
.tr-line{display:flex;flex-wrap:wrap;align-items:baseline;justify-content:space-between;gap:2px 12px;padding:8px 0;position:relative}
.tr-line+.tr-line{border-top:var(--hair) solid var(--sep)}
.tr-line-t{flex:1 1 55%;min-width:0;font-size:var(--fs-callout);display:flex;align-items:center;gap:6px;flex-wrap:wrap}
.tr-line-v{font-size:var(--fs-subhead);font-variant-numeric:tabular-nums;text-align:end}
.tr-line-v b.up{color:var(--green);font-weight:600}
.tr-line-v b.down{color:var(--red);font-weight:600}
.tr-line-i{color:var(--label-2);font-size:var(--fs-footnote)}
.tr-pr{color:var(--yellow);font-size:var(--fs-footnote)}
.tr-note{flex-basis:100%;font-size:var(--fs-footnote);color:var(--label-2);font-style:italic}
.tr-badge{font-size:var(--fs-caption2);font-weight:600;padding:1px 7px;border-radius:99px;color:var(--acc-ink);background:var(--acc-soft)}
.tr-by{font-size:var(--fs-caption);color:var(--label-2);margin-top:6px}
.tr-x{flex:none;display:grid;place-items:center;width:28px;height:28px;border-radius:50%;border:0;background:var(--surface-2);color:var(--label-2);cursor:pointer;font-size:var(--fs-caption2)}
.tr-x:active{transform:scale(var(--press-scale-sm))}
.tr-bars{display:grid;grid-auto-flow:column;grid-auto-columns:1fr;gap:6px;height:118px;align-items:end}
.tr-bar{display:grid;grid-template-rows:16px 1fr 16px;height:100%;text-align:center;min-width:0}
.tr-bar-n{font-size:var(--fs-caption2);color:var(--label-2);font-variant-numeric:tabular-nums;align-self:end}
.tr-bar-f{align-self:end;width:100%;border-radius:5px 5px 2px 2px;background:var(--acc-2);background:color-mix(in srgb,var(--acc) 42%,var(--surface-3))}
.tr-bar.now .tr-bar-f{background:var(--acc)}
.tr-bar-l{font-size:var(--fs-caption2);color:var(--label-3);white-space:nowrap;overflow:hidden;align-self:end}
.tr-weight{display:flex;align-items:flex-end;gap:16px;justify-content:space-between}
.tr-weight-v{font-size:var(--fs-title2);font-weight:650;font-variant-numeric:tabular-nums}
.tr-spark{display:block;width:100%;max-width:220px;height:40px;fill:none;stroke:var(--teal);stroke-width:2;stroke-linejoin:round;stroke-linecap:round}
.tr-card .tr-spark{margin:2px 0 6px}
.tr-weight .tr-spark{width:52%;margin:0}
.tr-wo{padding:0}
.tr-wo-h{display:grid;grid-template-columns:1fr auto;grid-template-areas:'d c' 'n c' 'm c' 'p c';align-items:center;width:100%;padding:12px 14px;background:none;border:0;color:inherit;font:inherit;text-align:start;cursor:pointer;row-gap:1px}
.tr-wo-h>.tr-pill{grid-area:p;justify-self:start;margin-top:5px}
.tr-wo-d{grid-area:d;font-size:var(--fs-caption);color:var(--label-2)}
.tr-wo-n{grid-area:n;font-size:var(--fs-body);font-weight:600;letter-spacing:var(--ls-body)}
.tr-wo-m{grid-area:m;font-size:var(--fs-footnote);color:var(--label-2);font-variant-numeric:tabular-nums}
.tr-wo-c{grid-area:c;color:var(--label-3);font-size:var(--fs-footnote)}
.tr-wo-b{padding:0 14px 6px}
.tr-wo-a{padding:4px 14px 14px;display:flex;gap:8px}
.tr-card>.tr-wo-a{padding-inline:0;padding-bottom:0}
.tr-comment{display:flex;gap:8px;align-items:flex-start;margin:0 14px 10px;padding:9px 12px;border-radius:12px;background:var(--acc-soft);font-size:var(--fs-subhead);line-height:var(--lh-small)}
.tr-comment .icn{flex:none;color:var(--acc-ink);margin-top:2px}
.tr-comment span:nth-child(2){flex:1;min-width:0;overflow-wrap:anywhere}
.tr-week-grid{display:grid;grid-template-columns:repeat(7,minmax(0,1fr));gap:4px}
@media (max-width:520px){.tr-week-grid{grid-template-columns:1fr}.tr-day{display:flex;gap:12px;align-items:baseline}}
.tr-day{padding:8px 6px;border-radius:10px;background:var(--surface-2);min-width:0}
.tr-day.on{background:var(--acc-soft)}
.tr-day-n{display:block;font-size:var(--fs-caption);font-weight:600;color:var(--label-2);min-width:34px}
.tr-day-r{display:block;font-size:var(--fs-footnote);overflow-wrap:anywhere}
.tr-day:not(.on) .tr-day-r{color:var(--label-3)}
.tr-foot{color:var(--label-2);font-size:var(--fs-footnote);margin:16px 4px 0;line-height:var(--lh-small)}
.tr-foot-a{margin-top:16px}
.tr-ph-n{color:var(--label-2);font-weight:500;font-variant-numeric:tabular-nums}
.tr-ph-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:6px}
@media (min-width:640px){.tr-ph-grid{grid-template-columns:repeat(4,minmax(0,1fr))}}
.tr-ph{position:relative;aspect-ratio:3/4;border:0;padding:0;border-radius:10px;overflow:hidden;background:var(--surface-2);color:var(--label-3);display:grid;place-items:center;cursor:pointer;transition:transform 160ms var(--ease)}
.tr-ph:active:not(:disabled){transform:scale(var(--press-scale-card))}
.tr-ph:disabled{cursor:default}
.tr-ph img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;opacity:0;transition:opacity 200ms ease}
.tr-ph.in img{opacity:1}
.tr-ph-d{position:absolute;inset-inline:0;bottom:0;padding:14px 6px 4px;font-size:var(--fs-caption2);color:#fff;text-align:start;background:linear-gradient(transparent,rgba(0,0,0,.55));font-variant-numeric:tabular-nums}
.tr-ph:not(.in) .tr-ph-d{background:none;color:var(--label-3)}
.tr-ph-big{margin:0 0 10px;border-radius:12px;overflow:hidden;background:var(--surface-2)}
.tr-ph-big img{display:block;width:100%;max-height:70vh;object-fit:contain;background:#000}
.tr-ph-wait{aspect-ratio:3/4;max-height:70vh}
.tr-ph-big figcaption{display:flex;align-items:center;justify-content:space-between;gap:8px;padding:8px 10px;font-size:var(--fs-footnote);color:var(--label-2)}
@media (prefers-reduced-motion:reduce){.tr-ph,.tr-ph img{transition:none}}

/* sheets: a code, a weigh-in */
.tr-code{display:flex;flex-direction:column;align-items:center;gap:8px;padding:6px 0 16px}
.tr-qr{width:184px;height:184px;border-radius:14px;background:#fff}
.tr-code-v{font:600 var(--fs-title3)/1.2 ui-monospace,SFMono-Regular,Menlo,monospace;letter-spacing:.06em;-webkit-user-select:all;user-select:all}
.tr-code-a{display:flex;flex-wrap:wrap;gap:8px;justify-content:center;margin-top:4px}
.tr-num{width:72px;text-align:end}
.tr-edit-ex{margin-top:10px;background:var(--surface-2)}
.tr-edit-h{display:flex;align-items:center;justify-content:space-between;gap:8px}
.tr-set{display:flex;align-items:center;gap:8px;min-height:44px}
.tr-set+.tr-set{border-top:var(--hair) solid var(--sep)}
.tr-set-l{flex:1;min-width:0;font-size:var(--fs-subhead);overflow-wrap:anywhere}
.tr-set .tr-num{flex:none}
.tr-pick{display:flex;flex-wrap:wrap;gap:6px;margin-top:8px}
.tr-pick-i{display:inline-flex;align-items:center;gap:5px;min-height:36px;padding:6px 12px;border:0;border-radius:99px;background:var(--surface-2);color:var(--label);font:inherit;font-size:var(--fs-subhead);cursor:pointer;max-width:100%;overflow-wrap:anywhere;text-align:start;transition:transform 160ms var(--ease)}
.tr-pick-i .icn{color:var(--acc-ink);flex:none}
.tr-pick-i:active{transform:scale(var(--press-scale))}
@media (max-width:360px){.tr-set .tr-num{width:60px}}
.tr-weigh{display:flex;align-items:center;gap:10px;margin:6px 0 16px;font-size:var(--fs-title2)}
.tr-weigh input{font-size:var(--fs-title2);flex:1;min-width:0}

/* the member's inbox and Home's line */
.tr-inbox-list{display:flex;flex-direction:column;gap:10px;padding:10px}
.tr-inbox-list .tr-card{background:var(--surface-2)}
.tr-inbox-h{display:flex;align-items:center;gap:10px;font-size:var(--fs-callout);line-height:var(--lh-small)}
.tr-inbox-h>span:nth-child(2){flex:1;min-width:0}
.tr-inbox-i{flex:none;display:grid;place-items:center;width:30px;height:30px;border-radius:9px;color:#fff;background:var(--tint);font-size:var(--fs-subhead)}
.tr-inbox-i:where([style*="var(--green)"]){color:var(--on-green)}
.tr-inbox-l{margin:10px 0 0 40px;padding:0;list-style:none;font-size:var(--fs-subhead);display:flex;flex-direction:column;gap:3px}
.tr-inbox-p{margin:8px 0 0 40px;font-size:var(--fs-subhead);color:var(--label-2);line-height:var(--lh-small)}
.tr-quote{margin:8px 0 0 40px;padding:8px 12px;border-inline-start:3px solid var(--acc);background:var(--surface);border-radius:0 10px 10px 0;font-size:var(--fs-subhead);line-height:var(--lh-small);overflow-wrap:anywhere}
.tr-inbox .tr-code-a{justify-content:flex-start;margin:12px 0 0 40px}
.tr-inbox.new .tr-inbox-h b::after{content:'';display:inline-block;width:7px;height:7px;border-radius:50%;background:var(--blue);margin-inline-start:6px;vertical-align:middle}
.tr-notice{display:flex;align-items:center;gap:12px;width:100%;margin:-6px 0 14px;padding:11px 14px;border:0;border-radius:var(--r-card);background:var(--surface);color:inherit;font:inherit;text-align:start;cursor:pointer;
  transition:transform var(--fast) var(--ease)}
.tr-notice:active{transform:scale(var(--press-scale-card))}
.tr-notice-t{flex:1;min-width:0;font-size:var(--fs-callout);font-weight:500;line-height:var(--lh-small)}
.tr-controls .tr-chips{flex:1;min-width:0;margin:0;flex-wrap:nowrap;overflow-x:auto;scrollbar-width:none;padding:2px 0}
.tr-controls .tr-chips::-webkit-scrollbar{display:none}
.tr-sort{flex:none}
.tr-pill.more{--pill:var(--grey)}
.tr-tabs button{font-size:var(--fs-footnote)}
.tr-wo .tr-wo-a{padding:0 8px 8px;margin-top:-6px}
.tr-wo .tr-comment+.tr-wo-a{margin-top:0}
.btn.tr-danger{color:var(--red)}
.tr-foot-a{display:flex;justify-content:flex-start}

/* Stats: the all-time sums under "Lifted in total", and the cardio week card (1.4.5, Q9/Q13). */
.kpis .lifetime-sub{margin-top:2px;font-variant-numeric:tabular-nums}
.kpis .lifetime-like{margin-top:2px;color:var(--label-2);font-style:italic}
.cardio-week .cardio-num{font-size:var(--fs-title2,22px);font-weight:700;letter-spacing:-.01em;margin:4px 0 2px;font-variant-numeric:tabular-nums}
.cardio-week .cardio-done{color:var(--win-ink);margin-bottom:4px}
.cardio-week .pbar{margin:8px 0 2px}
.cardio-week .pbar i{background:var(--acc)}
.cardio-bars{position:relative;display:grid;grid-template-columns:repeat(8,minmax(0,1fr));align-items:end;gap:6px;height:64px;margin-top:12px}
.cardio-bar{display:block;height:calc(max(var(--h,0),.04) * 100%);border-radius:5px 5px 2px 2px;background:var(--surface-3);background:color-mix(in srgb,var(--acc) 34%,var(--surface-2))}
.cardio-bar.now{background:var(--acc)}
.cardio-bar.met{background:var(--acc);background:color-mix(in srgb,var(--acc) 70%,var(--surface-2))}
.cardio-bar.now.met{background:var(--acc)}
.cardio-goal{position:absolute;inset-inline:0;bottom:calc(var(--g,0) * 100%);border-top:1.5px dashed var(--sep);border-top:1.5px dashed color-mix(in srgb,var(--label) 35%,transparent);pointer-events:none}
.cardio-axis{margin-top:4px}
.cardio-week .cardio-kind{display:flex;align-items:center;gap:5px;margin-top:2px}
.cardio-week .cardio-kind .icn{font-size:var(--fs-footnote)}
/* The other goals: one small row each, the name and the numbers over a thin bar. */
.cardio-goals{list-style:none;margin:10px 0 0;padding:0;display:grid;gap:8px}
.cardio-goal-row{display:grid;grid-template-columns:auto minmax(0,1fr) auto;align-items:center;column-gap:6px;row-gap:4px;font-size:var(--fs-footnote)}
.cardio-goal-row .icn{color:var(--label-2)}
.cardio-goal-row .cg-name{min-width:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.cardio-goal-row .cg-num{color:var(--label-2);font-variant-numeric:tabular-nums}
.cardio-week .cardio-goal-row .pbar{grid-column:1/-1;height:5px;margin:0}
.cardio-goal-row.met .cg-num{color:var(--win-ink)}

/* Plan: routines in folders (1.4.5, Q11). The folder is a quiet header that folds its routines
   away; the chevron turns with it. */
.plan-folder{display:flex;align-items:center;gap:10px;width:100%;padding:14px 4px 8px;color:var(--label-2);text-align:start;font-size:var(--fs-subhead);font-weight:600}
.plan-folder .icn{flex:none}
.plan-folder .grow{min-width:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;color:var(--label)}
.plan-folder .n{font-weight:400;font-variant-numeric:tabular-nums}
.plan-folder .chev{transition:transform var(--fast) var(--ease)}
.plan-folder[aria-expanded="true"] .chev{transform:rotate(90deg)}
[dir="rtl"] .plan-folder[aria-expanded="false"] .chev{transform:rotate(180deg)}
@media (prefers-reduced-motion:reduce){.plan-folder .chev{transition:none}}

/* Tempo (#572, components/Tempo.jsx): the tag on an exercise, the picker's big readout and the
   guide's stage. The phase tints the stage so a glance from the bench says lower or lift. */
.tag.tempo-tag{border:0;font:inherit;font-size:var(--fs-caption);font-weight:600;cursor:pointer;font-variant-numeric:tabular-nums}
.tag.tempo-tag .icn{font-size:var(--fs-caption)}
.tempo-big{font-size:2.125rem;font-weight:700;letter-spacing:.04em;text-align:center;margin:4px 0 12px;font-variant-numeric:tabular-nums;color:var(--label)}
.tempo-stage{display:grid;place-items:center;gap:2px;min-height:168px;margin:6px 0 14px;padding:18px 12px;border-radius:18px;
  background:var(--surface-2);text-align:center;transition:background-color .25s ease}
.tempo-stage.ph-down{background:var(--surface-2);background:color-mix(in srgb,var(--blue) 18%,var(--surface-2))}
.tempo-stage.ph-up{background:var(--surface-2);background:color-mix(in srgb,var(--green) 20%,var(--surface-2))}
.tempo-stage.ph-bottom,.tempo-stage.ph-top{background:var(--surface-2);background:color-mix(in srgb,var(--orange) 16%,var(--surface-2))}
.tempo-phase{font-size:var(--fs-title2);font-weight:700;color:var(--label)}
.tempo-count{font-size:4rem;line-height:1;font-weight:700;font-variant-numeric:tabular-nums;color:var(--label)}
.tempo-sub{font-size:var(--fs-footnote);color:var(--label-2)}
@media (prefers-reduced-motion:reduce){.tempo-stage{transition:none}}
/* WebDAV backup (#582): the last run's line, in the warning tint when it failed. */
.intg-note.warn{color:var(--orange-ink, var(--orange))}
/* The calendar feed's address (components/CalendarFeed.jsx): readable, selectable, never wider
   than the sheet. */
.cal-url{background:var(--surface-2);border-radius:12px;padding:10px 12px;margin:4px 0 8px;user-select:all;-webkit-user-select:all}
.cal-url code{font-size:var(--fs-footnote);word-break:break-all;color:var(--label);font-family:ui-monospace,SFMono-Regular,Menlo,monospace}
/* The rep-record table of the exercise history sheet (lib/set-records.js repRecordTable): reps,
   the heaviest for that many with its date, and greyed what the best e1RM says is possible. */
.reptable{width:100%;border-collapse:collapse;font-size:var(--fs-footnote);font-variant-numeric:tabular-nums}
.reptable th,.reptable td{padding:6px 4px;text-align:start;border-bottom:var(--hair) solid var(--sep)}
.reptable thead th{font-size:var(--fs-caption);font-weight:500;color:var(--label-2);padding-top:0}
.reptable tbody th{width:3.5em;font-weight:600;color:var(--label-2)}
.reptable td:last-child{text-align:end;white-space:nowrap}
.reptable tr:last-child th,.reptable tr:last-child td{border-bottom:0}
/* Recovery in hours (Stats → Muscles → Fatigue): each tired muscle and when it is ready again.
   One line each, the wait and the clock time in tabular figures so the column reads down. */
.rec-etas{margin-top:12px;border-top:var(--hair) solid var(--sep);padding-top:8px}
.rec-etas-h{font-size:var(--fs-caption);font-weight:600;color:var(--label-2);text-transform:uppercase;letter-spacing:.04em;margin-bottom:2px}
.rec-eta{display:grid;grid-template-columns:auto 1fr auto auto;align-items:center;gap:8px;width:100%;min-height:40px;padding:6px 4px;
  border:0;border-radius:var(--r-sm);background:none;color:var(--label);font:inherit;font-size:var(--fs-footnote);text-align:start;cursor:pointer;
  font-variant-numeric:tabular-nums;transition:background var(--fast) var(--ease)}
.rec-eta:active{background:var(--press-fill)}
.rec-eta.on{background:var(--press-fill)}
.rec-eta .rec-n{min-width:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.rec-eta .rec-t{color:var(--label-2)}
.rec-eta .rec-at{color:var(--label-2);min-width:5.5em;text-align:end}
.rec-dot{width:8px;height:8px;border-radius:50%;background:var(--yellow)}
.rec-dot.fatigued{background:var(--red)}
/* Tools (Stats → More → Tools, views/Tools.jsx): one card per calculator, a headline with its
   icon, the inputs as the app's steppers, and one big answer. */
.tools-card{padding:14px 14px 12px}
.tools-h{display:flex;align-items:center;gap:8px;margin:0 0 10px;font-size:var(--fs-body);font-weight:600;letter-spacing:-.01em}
.tools-h .icn{color:var(--acc-ink);font-size:1.125rem}
.tools-sub{margin:14px 0 6px;font-size:var(--fs-subhead);font-weight:600}
.tools-chips{margin-bottom:10px;flex-wrap:wrap;overflow:visible}
/* A long exercise name (or a long translation of one) stays inside the card: one line, cut with an
   ellipsis on the name, so the chip keeps its hit area (::before) around it. */
.tools-chips .chip{flex:none;max-width:100%;display:inline-flex}
.tools-chips .chip>span{min-width:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.tools-chips .chip.add{display:inline-flex;align-items:center;gap:4px;color:var(--acc-ink)}
.tools-result{display:flex;flex-direction:column;gap:2px;padding:6px 0 2px}
.tools-big{font-size:var(--fs-title2);font-weight:600;letter-spacing:-.02em;font-variant-numeric:tabular-nums}
.tools-tiles{margin-bottom:4px}
.tools-tiles .tile{background:var(--surface-2)}
.tools-table td:first-of-type{text-align:start}
.tools-table tbody th{width:auto;white-space:nowrap}
.tools-time{display:flex;flex-direction:column;gap:4px;flex:1;min-width:0}
.tools-time .stp-l{text-align:start}
.tools-time input{width:100%;font-variant-numeric:tabular-nums}
.tools-foot{text-align:center;margin:4px 16px 24px}

/* ---------------------------------------------------------- journal -- */
/* Stats → More → Journal (views/Journal.jsx): a feed of notes. The note is the content, so it gets
   the body size and three lines; the heading and the "where and when" line stay small. */
.journal .searchf{margin-bottom:8px}
.journal .chips{margin:0 -4px 2px}
.jn-folders .chip.on .icn:last-child{font-size:var(--fs-caption);margin-inline-start:-2px}
.jn-filters .chip .icn:last-child{font-size:var(--fs-caption);color:var(--label-3)}
.jn-filters .chip.on .icn:last-child{color:inherit}
.jn-kinds .chip .dim{font-variant-numeric:tabular-nums;margin-inline-start:2px}
.jn-save{background:transparent;box-shadow:inset 0 0 0 1px var(--sep);color:var(--acc-ink)}
.jn-group .sec{margin-top:18px}
.jn-row{align-items:flex-start}
.jn-row .lrow-i{margin-top:2px}
.jn-text{
  font-size:var(--fs-subhead);line-height:var(--lh-small);color:var(--label);margin:2px 0 3px;white-space:pre-wrap;overflow-wrap:anywhere;
  display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;overflow:hidden;
}
.jn-media{color:var(--label-3);font-size:var(--fs-footnote);flex:none;margin-top:4px}
.jn-gym .jn-i,.jn-recovery .jn-i{background:color-mix(in srgb,var(--teal) 16%,transparent);color:var(--teal-ink)}
.jn-standing .jn-i,.jn-tip .jn-i{background:color-mix(in srgb,var(--yellow) 18%,transparent);color:var(--gold-ink)}
@supports not (color: color-mix(in srgb, red 50%, blue)){.jn-gym .jn-i,.jn-recovery .jn-i,.jn-standing .jn-i,.jn-tip .jn-i{background:var(--surface-3)}}
.jn-none{text-align:center;padding:28px 12px}
.jn-view-kind{display:flex;align-items:center;gap:6px;margin-bottom:6px;text-transform:none}
.jn-view-text{font-size:var(--fs-body);line-height:1.5;white-space:pre-wrap;overflow-wrap:anywhere;user-select:text;-webkit-user-select:text;
  background:var(--surface);border-radius:12px;padding:12px 14px}
/* Settings → Data → Delete workouts only: the count, said before anything happens. */
.del-wk-count{display:flex;flex-direction:column;gap:3px;padding:12px 14px;border-radius:12px;background:var(--surface)}
.del-wk-count b{font-size:var(--fs-body);font-weight:600}
/* A check-in's blood pressure: two numbers and a slash in one row (views/Measurements.jsx). */
.measure-bp .measure-input{gap:6px}
.measure-bp .bp-slash{color:var(--label-3);font-size:var(--fs-title3)}
.measure-note{margin-top:10px}
.measure-history .measure-note-line{margin-top:6px;font-size:var(--fs-footnote);color:var(--label-2);white-space:pre-wrap;overflow-wrap:anywhere}
/* A day's recovery sessions in the day sheet (sheets.jsx DayOverride), stacked like a list. */
.day-recov{display:flex;flex-direction:column;gap:8px}
/* ---- The circuit player (components/CircuitPlayer.jsx): one clock, the whole screen ----
   Flat ground, the phase in one colour (work: the accent, rest: blue, get ready: orange), the
   numbers tabular so the clock never jitters, every control a thumb-sized target. Above the
   app, under the sheets (#modal-root, z 100), so a confirm can still open over it. */
.cp-screen{position:fixed;inset:0;z-index:95;background:var(--bg);color:var(--label);display:flex;justify-content:center;
  overflow-y:auto;overscroll-behavior:contain;outline:none;
  padding:calc(var(--sat) + 8px) 16px calc(var(--sab) + 16px);
  --cp-phase:var(--acc);animation:cp-in 260ms var(--ease)}
@keyframes cp-in{from{opacity:0;transform:translateY(24px)}to{opacity:1;transform:none}}
.cp-body{width:100%;max-width:520px;display:flex;flex-direction:column;align-items:center;gap:14px;min-height:100%}
.cp-run.is-rest{--cp-phase:var(--blue)}
.cp-run.is-prep{--cp-phase:var(--orange)}
.cp-top{width:100%;display:grid;grid-template-columns:44px 1fr 44px;align-items:center;gap:8px;min-height:44px}
.cp-top .iconbtn{width:40px;height:40px}
.cp-top-t{text-align:center;font-size:var(--fs-subhead);font-weight:600;color:var(--label-2,var(--label-dim));font-variant-numeric:tabular-nums}
.cp-voice{position:relative;justify-self:end}
.cp-voice[aria-pressed="true"]{background:var(--acc-soft);color:var(--acc-ink)}
.cp-voice-off{position:absolute;width:22px;height:2px;background:currentColor;transform:rotate(-45deg);border-radius:1px}
.cp-num{font-variant-numeric:tabular-nums}
.cp-clock{position:relative;width:min(72vw,40vh,320px);aspect-ratio:1;display:grid;place-items:center;flex:none}
.cp-ring{position:absolute;inset:0;width:100%;height:100%;transform:rotate(-90deg)}
.cp-ring circle{fill:none;stroke-width:5}
.cp-ring-bg{stroke:var(--surface-raised)}
.cp-ring-fg{stroke:var(--cp-phase);stroke-linecap:round}
.cp-clock-in{position:relative;display:flex;flex-direction:column;align-items:center;gap:2px}
.cp-word{font-size:var(--fs-callout);font-weight:600;color:var(--cp-phase)}
.cp-time{font-size:clamp(3.5rem,19vw,6.5rem);font-weight:700;line-height:1;letter-spacing:-.04em}
.cp-cap{font-size:var(--fs-footnote);color:var(--label-dim);text-align:center}
.cp-station{width:100%;display:flex;flex-direction:column;align-items:center;gap:8px;text-align:center}
.cp-kicker{font-size:var(--fs-footnote);font-weight:600;color:var(--cp-phase)}
.cp-media{width:min(100%,46vh,320px)}
.cp-media .exmedia{border-radius:var(--r-lg)}
/* Names in the circuit timer arrive already cased (exerciseNameText): a capitalize on top turned
   your own "am Turm" into "Am Turm" and re-cased German names. */
.cp-name{margin:0;font-size:var(--fs-title2,1.375rem);line-height:var(--lh-title);letter-spacing:var(--ls-title)}
.cp-target{font-size:var(--fs-body);color:var(--label-2,var(--label-dim));font-variant-numeric:tabular-nums;min-width:7.5em}
.cp-reps{display:flex;align-items:center;gap:12px}
.cp-round-btn{width:48px;height:48px;border-radius:50%;background:var(--surface);color:var(--label);display:grid;place-items:center;font-size:var(--fs-title3);
  transition:transform var(--fast) var(--ease),background var(--fast)}
.cp-round-btn:active{transform:scale(var(--press-scale-sm))}
.cp-after{display:flex;gap:6px;font-size:var(--fs-subhead);color:var(--label-dim)}
.cp-after .cp-kicker{text-transform:none;color:var(--label-dim)}
.cp-ctrl{width:100%;display:grid;grid-template-columns:1fr 1.6fr 1fr;gap:10px;margin-top:auto;padding-top:8px}
.cp-ctrl button{min-height:64px;border-radius:var(--r-xl);display:flex;flex-direction:column;align-items:center;justify-content:center;gap:2px;
  font-size:var(--fs-footnote);font-weight:600;transition:transform var(--fast) var(--ease),opacity var(--fast)}
.cp-ctrl button .ic,.cp-ctrl button svg{font-size:var(--fs-title2)}
.cp-ctrl button:active:not(:disabled){transform:scale(var(--press-scale))}
.cp-ctrl button:disabled{opacity:.4}
.cp-side{background:var(--surface);color:var(--label)}
.cp-main{background:var(--cp-phase);color:var(--on-acc);font-size:var(--fs-callout)!important}
.cp-run.is-rest .cp-main,.cp-run.is-prep .cp-main{color:#fff}
.cp-stop{min-height:44px;padding:0 16px;color:var(--red);font-size:var(--fs-subhead);font-weight:500}
.cp-ready-h{margin:12px 0 0;font-size:var(--fs-large);line-height:var(--lh-tight);letter-spacing:var(--ls-large);text-align:center}
.cp-ready-s{margin:0;color:var(--label-2,var(--label-dim));font-size:var(--fs-subhead);text-align:center;display:flex;gap:6px;align-items:center;justify-content:center}
.cp-stations{list-style:none;margin:6px 0 0;padding:0;width:100%;display:flex;flex-direction:column;gap:2px;background:var(--surface);border-radius:var(--r-card);overflow:hidden}
.cp-st{display:flex;align-items:center;gap:12px;padding:10px 14px;min-height:56px}
.cp-st+.cp-st{box-shadow:inset 0 var(--hair) 0 var(--sep)}
.cp-st-m{display:flex;flex-direction:column;min-width:0}
.cp-st-n{font-weight:600}
.cp-st-s{font-size:var(--fs-footnote);color:var(--label-dim);font-variant-numeric:tabular-nums}
.cp-ready-go{width:100%;margin-top:auto;padding-top:12px}
.cp-ready-go .btn,.cp-result>.btn,.cp-ask>.btn{width:100%;min-height:56px}
.cp-ask{justify-content:center}
.cp-ask-n{font-size:5rem;font-weight:700;font-variant-numeric:tabular-nums;line-height:1}
.cp-ask-row{display:flex;gap:24px;margin-bottom:12px}
.cp-ask-row .cp-round-btn{width:64px;height:64px;font-size:1.625rem}
.cp-result-ico{font-size:3.25rem;color:var(--acc-ink);display:flex;margin-top:8px}
.cp-score{font-size:clamp(2rem,9vw,2.75rem);font-weight:700;letter-spacing:-.03em;font-variant-numeric:tabular-nums;text-align:center}
.cp-rounds,.cp-next-l{list-style:none;margin:0;padding:0;width:100%;background:var(--surface);border-radius:var(--r-card)}
.cp-rounds li,.cp-next-l li{display:flex;justify-content:space-between;gap:12px;padding:12px 14px;min-height:44px;align-items:center}
.cp-rounds li+li,.cp-next-l li+li{box-shadow:inset 0 var(--hair) 0 var(--sep)}
.cp-next{width:100%;display:flex;flex-direction:column;gap:8px}
.cp-next-h{margin:6px 2px 0;font-size:var(--fs-subhead);font-weight:600;color:var(--label-dim)}
.cp-result>.btn:last-child{margin-top:auto}
@media (prefers-reduced-motion: reduce){.cp-screen{animation:none}}
@media (max-height:640px){.cp-media{width:min(100%,34vh)}.cp-clock{width:min(60vw,32vh)}}
/* The circuit's card in the workout (views/Workout.jsx CircuitCard). */
.cc{display:flex;align-items:center;gap:12px;padding:12px 14px;margin:0 0 10px;border-radius:var(--r-card);background:var(--acc-soft)}
.cc-m{flex:1;min-width:0;display:flex;flex-direction:column;gap:2px}
.cc-t{font-weight:600;font-variant-numeric:tabular-nums}
.cc-s{font-size:var(--fs-footnote);color:var(--label-2,var(--label-dim))}
.cc .btn{flex:none}
/* A saved workout's circuits (components/CircuitCard.jsx CircuitResults). */
.cr{display:flex;flex-direction:column;gap:8px;margin:0 0 12px;text-align:start}
.cr-i{padding:12px 14px;border-radius:var(--r-card);background:var(--surface)}
.cr-h{display:flex;align-items:center;gap:6px;font-size:var(--fs-footnote);font-weight:600;color:var(--acc-ink)}
.cr-v{font-size:var(--fs-title3,1.25rem);font-weight:700;font-variant-numeric:tabular-nums;margin-top:2px}
.cr-s{font-size:var(--fs-footnote);color:var(--label-2,var(--label-dim));font-variant-numeric:tabular-nums;margin-top:2px}
.cr-s.accent{color:var(--acc-ink)}
/* Favourite routines (#327): the starred ones under their own quiet heading on Plan. */
.plan-favs-h{display:flex;align-items:center;gap:2px;margin:4px 2px 8px}
/* The skill ladder's next rung under the progression line (views/Workout.jsx LadderNext). */
.ladder-next{display:flex;align-items:center;gap:10px;margin:6px 0 0;padding:10px 12px;border-radius:var(--r);background:var(--acc-soft);color:var(--label)}
.ladder-next .grow{display:grid;gap:1px;min-width:0}
.ladder-next b{font-weight:600;font-size:var(--fs-callout);overflow-wrap:anywhere}
.ladder-next-i{flex:none;color:var(--acc-ink);font-size:var(--fs-title3)}
.ladder-next-ok{flex:none;color:var(--green)}
/* The session builder (components/SessionBuilder.jsx): a duration switch, the picks as a plain
   list with why each is there, the total, then Start and the two quieter actions. */
.mx-build{margin-top:12px}
.sb-note{display:flex;align-items:flex-start;gap:8px;margin-top:12px;padding:10px 12px;border-radius:var(--r);background:var(--surface);color:var(--label-2);line-height:var(--lh-small);text-wrap:pretty}
.sb-note .icon,.sb-note svg{flex:none;margin-top:1px}
.sb-item .ss{white-space:normal}
.sb-total{margin:10px 2px 0}
.sb-actions{display:grid;gap:8px;margin-top:16px}
.sb-actions-2{display:grid;grid-template-columns:1fr 1fr;gap:8px;align-items:stretch}
/* Skill ladders (components/Ladders.jsx): each chain a card, its rungs a vertical track with a dot
   per rung, filled once reached, the next one ringed in the accent. Shapes as well as colour. */
.ladder-card h3{font-size:var(--fs-title3)}
.ladder-steps{list-style:none;margin:12px 0 0;padding:0;display:grid;gap:2px;position:relative}
.ladder-step button{display:flex;align-items:center;gap:12px;width:100%;min-height:40px;padding:6px 8px;border:0;border-radius:10px;background:none;color:var(--label);font:inherit;text-align:start;cursor:pointer;touch-action:manipulation;transition:background var(--fast)}
.ladder-step button:active{background:var(--press-fill)}
.ladder-dot{flex:none;display:grid;place-items:center;width:20px;height:20px;border-radius:50%;box-shadow:inset 0 0 0 1.5px var(--label-3);font-size:var(--fs-caption);color:var(--on-acc);--icon-stroke:2.6}
.ladder-step.is-done .ladder-dot{background:var(--acc);box-shadow:none}
.ladder-step.is-next .ladder-dot{box-shadow:inset 0 0 0 2.5px var(--acc)}
.ladder-step.is-todo .ladder-n{color:var(--label-2)}
.ladder-n{flex:1;min-width:0;font-size:var(--fs-subhead);line-height:var(--lh-small)}
.ladder-step.is-next .ladder-n{font-weight:600}
.ladder-tag{flex:none;font-size:var(--fs-caption);font-weight:600;color:var(--acc-ink)}
.ladder-edit-list{list-style:none;padding:0}
.ladder-num{flex:none;width:22px;text-align:center;color:var(--label-2);font-variant-numeric:tabular-nums}
/* Your own kit (components/KitChips.jsx): the chips, then a field with a plus to name a new one. */
.kit-add{display:flex;align-items:center;gap:8px}
.kit-add .input{flex:1;min-width:0}

/* Settings → About & updates → Network log (views/NetworkLog.jsx): the count first, big, then who. */
.netlog-hero{display:flex;flex-direction:column;align-items:center;text-align:center;gap:6px;padding:8px 16px 22px}
.netlog-ico{display:grid;place-items:center;width:52px;height:52px;border-radius:16px;background:rgba(48,209,88,.16);background:color-mix(in srgb, var(--green) 16%, transparent);color:var(--green);font-size:1.625rem}
.netlog-n{font-size:var(--fs-title2);font-weight:700;letter-spacing:-.01em;font-variant-numeric:tabular-nums;margin-top:6px}
.netlog-lead{margin:0;max-width:34ch;font-size:var(--fs-subhead);color:var(--label-2);line-height:1.4;text-wrap:pretty}
.netlog-url{font-family:ui-monospace,SFMono-Regular,Menlo,monospace;font-size:var(--fs-footnote);word-break:break-all}

/* Settings → Look & Home → Motion: Less (lib/display-prefs.js), the app's own Reduce Motion. */
.reduce-motion *, .reduce-motion *::before, .reduce-motion *::after{animation-duration:.01ms !important;animation-iteration-count:1 !important;transition-duration:.01ms !important;scroll-behavior:auto !important}

/* Settings → Timer alerts → Voice (components/VoiceSettings.jsx): speed and pitch as a slider under
   the row's title, with its value beside the title and the two ends named under the track; a
   line of your own as a field with its play and bin buttons; the record row while it records. */
.voice-sld{align-items:flex-start}
.voice-sld .lrow-i{margin-top:1px}
.voice-sld .lrow-m{gap:4px;min-width:0}
.voice-sld-h{display:flex;align-items:baseline;justify-content:space-between;gap:12px}
.voice-sld-h .lrow-v{font-variant-numeric:tabular-nums;color:var(--label-2)}
.voice-sld-ends{display:flex;justify-content:space-between;font-size:var(--fs-caption, 12px);color:var(--label-2)}
.voice-line{gap:6px;padding-block:8px}
.voice-line .field{flex:1;min-width:0;background:var(--surface-2)}
.voice-rec .lrow-i{animation:voice-rec-pulse 1.2s var(--ease) infinite alternate}
@keyframes voice-rec-pulse{from{opacity:1}to{opacity:.55}}
@media (prefers-reduced-motion:reduce){.voice-rec .lrow-i{animation:none}}

/* Settings → Look & Home → Text size (components/DisplayRows.jsx): the preview over the choices,
   a set row's three lines in the app's own roles, so it grows exactly as the app does. */
.tsz-preview{background:var(--surface);border-radius:var(--r-card);padding:12px 16px;margin-bottom:14px;text-align:start;overflow-wrap:anywhere}
.tsz-p-t{font-size:var(--fs-title3);line-height:var(--lh-title);font-weight:600;letter-spacing:var(--ls-title)}
.tsz-p-s{font-size:var(--fs-subhead);color:var(--label-2);margin-top:2px;font-variant-numeric:tabular-nums}
.tsz-p-f{font-size:var(--fs-footnote);color:var(--label-3);margin-top:6px}

/* A workout that ended by itself (sheets.jsx AutoEndedNote): on the summary and in History. */
.auto-ended{display:flex;align-items:center;gap:10px;flex-wrap:wrap;text-align:start;background:var(--surface);border-radius:var(--r-card);padding:10px 12px;margin:4px 0 12px}
.auto-ended-i{flex:none;font-size:var(--fs-title3);color:var(--label-2)}
.auto-ended-m{flex:1 1 12rem;min-width:0}
.auto-ended-t{font-size:var(--fs-subhead);font-weight:600}
.auto-ended-s{font-size:var(--fs-footnote);color:var(--label-2);margin-top:2px}
.auto-ended .btn{flex:none;margin-inline-start:auto}

/* "Still training?" / "Looks like you left the gym" (components/ForgottenPrompt.jsx). */
.fgt{text-align:center;padding:6px 2px 2px}
.fgt-i{display:grid;place-items:center;width:52px;height:52px;margin:0 auto 10px;border-radius:99px;background:var(--acc-soft);color:var(--acc-ink);font-size:var(--fs-title2)}
.fgt h3{margin:0 0 6px}
.fgt-s{color:var(--label-2);font-size:var(--fs-subhead);line-height:1.35;margin:0 auto 16px;max-width:30rem}
.fgt-b{display:flex;flex-direction:column;gap:8px}
.fgt-b .btn{width:100%}

/* Resistance bands (components/Bands.jsx): each chip wears its band's own colour, a dot at rest
   and a tinted fill with a ring of that colour once picked, so the colour is the meaning. */
.bandchips{display:flex;flex-wrap:wrap;gap:6px;margin:2px 0 8px 32px}
.bandchips.plan{margin-left:0}
.chip.band{display:inline-flex;align-items:center;gap:6px;box-shadow:inset 0 0 0 1px transparent}
.chip.band.on-band{background:var(--surface-3);background:color-mix(in srgb,var(--band) 22%,var(--surface));box-shadow:inset 0 0 0 1.5px var(--band);font-weight:600}
.bandchips .chip.add{display:inline-flex;align-items:center;gap:4px;color:var(--acc-ink)}
.bandchips .chip.add svg{width:13px;height:13px}
.settag{color:var(--tag);font-size:.72em;margin-inline-start:3px;line-height:1;vertical-align:.12em}
.wd-set .settag{margin-inline-start:6px}
.settag.big{font-size:1.25rem;margin:0;vertical-align:0}
.chip.band .band-lvl{color:var(--label-2);font-weight:500}
.chip.band .band-lvl::before{content:'·';margin-inline-end:6px;color:var(--label-3)}
.focus-bands{margin:10px 0 2px}
.banddot{width:10px;height:10px;border-radius:50%;background:var(--band);flex:none;box-shadow:inset 0 0 0 1px var(--sep);box-shadow:inset 0 0 0 1px color-mix(in srgb,var(--label) 18%,transparent)}
.banddot.big{width:16px;height:16px}
.banddots{display:inline-flex;gap:3px;vertical-align:middle;margin-left:4px}
.bandrow{display:flex;flex-wrap:wrap;align-items:center;gap:4px;padding:4px 8px;border-bottom:1px solid var(--sep)}
.bandrow:last-child{border-bottom:0}
.bandrow-main{flex:1;display:flex;align-items:center;gap:10px;min-height:44px;text-align:left;min-width:0}
.bandrow-name{flex:1;min-width:0;overflow-wrap:anywhere}
.bandedit{flex-basis:100%;display:grid;gap:10px;padding:4px 0 12px}
.bandswatches{display:flex;flex-wrap:wrap;gap:10px}
.bandswatch{width:32px;height:32px;border-radius:50%;background:var(--band);box-shadow:inset 0 0 0 1px var(--sep);box-shadow:inset 0 0 0 1px color-mix(in srgb,var(--label) 18%,transparent);transition:transform var(--fast) var(--ease)}
.bandswatch:active{transform:scale(var(--press-scale))}
.bandswatch.on{box-shadow:0 0 0 2px var(--bg),0 0 0 4px var(--band)}
@supports not (color: color-mix(in srgb, red 50%, blue)){.chip.band.on-band{background:var(--surface-3)}}
/* ------------------------------------------------- the live widget (v1.4.5) -- */
/* Settings > Workout > Live widget (components/LiveWidgetSettings.jsx) and its previews
   (components/LiveGlance.jsx): the platforms' own surfaces, drawn as close as the web gets, from
   the payload the phone gets. System type, tabular numbers, the accent on the clock and the one
   primary button (dark text on a green fill). */
.gl-settings{display:flex;flex-direction:column}
.gl-preview-head{display:flex;flex-direction:column;gap:12px;margin:4px 0 8px}
.gl-surface,.gl-kinds,.gl-moments{width:100%}
.gl-kinds button span{font-size:var(--fs-footnote)}
/* Five kinds share 358px at 390 wide: a long single word ("Bæreøvelser", "Transportes") ran out of
   its segment and into the next one (QA 1.4.5, Danish). Tighter sides, and a word that still does
   not fit breaks, hyphenated where the language allows. */
.gl-kinds button{padding-inline:3px}
.gl-kinds button span{min-width:0;text-align:center;hyphens:auto;overflow-wrap:anywhere}
/* The same for the surfaces (three on the web: "Dynamic Island" took two lines and pushed out of
   its segment) and the moments ("Your workout" makes four while a workout runs). */
.gl-surface button,.gl-moments button{padding-inline:4px}
.gl-surface button span,.gl-moments button span{min-width:0;text-align:center;hyphens:auto;overflow-wrap:anywhere;line-height:1.15}
/* The moments under the preview: the app's own segmented control (the lime chips are gone), a
   little taller than usual so the pinned block keeps a full-size target. */
.gl-moments button{min-height:36px}
.gl-moments button::before{inset:-4px 0}
.gl-lede{margin:0 4px 14px;color:var(--label-2);font-size:var(--fs-footnote);line-height:var(--lh-small)}
/* The preview stays in view while the switches scroll under it (StickyPreview): pinned under the
   status bar on the page's own frosted ground, edge to edge. Pinned, it drops the wallpaper's clock
   and tightens; on a short phone it is compact from the start, so it never eats the screen. */
.gl-sticky-mark{height:1px;margin-bottom:-1px}
.gl-sticky{position:sticky;top:calc(var(--sat) + var(--conn));z-index:15;display:flex;flex-direction:column;gap:10px;
  margin:0 calc(-1 * var(--pad)) 12px;padding:6px var(--pad) 10px;
  background:var(--bg);background:color-mix(in srgb,var(--bg) 94%,transparent);
  -webkit-backdrop-filter:saturate(180%) blur(10px);backdrop-filter:saturate(180%) blur(10px)}
.gl-sticky.stuck{box-shadow:0 1px 0 var(--sep)}
.gl-sticky.stuck .gl-wall-time{display:none}
.gl-sticky.stuck .gl-stage{min-height:0;padding-top:8px}
@media (max-height:760px){
  .gl-sticky .gl-wall-time{display:none}
  .gl-sticky .gl-stage{min-height:0;padding-top:8px}
}
/* A very short screen (a phone on its side, a split view): the block scrolls with the page. */
@media (max-height:599px){.gl-sticky{position:static}}
/* Keyboard focus and a search hit never land under the pinned block (its height, set by StickyPreview). */
.gl-settings .lrow,.gl-settings .seg{scroll-margin-top:calc(var(--gl-stuck,280px) + 8px)}
@media (prefers-reduced-motion:no-preference){.gl-sticky .gl-stage{transition:padding-top var(--fast,160ms) var(--ease,ease-out)}}
@supports not ((backdrop-filter:blur(1px)) or (-webkit-backdrop-filter:blur(1px))){.gl-sticky{background:var(--bg)}}
/* The status card: the master switch, what is in the way (label-coloured words beside the orange
   sign, never orange words alone), and "Try it" as a row like Voice's. */
.gl-status{margin-top:4px}
.gl-warn .lrow-t{font-size:var(--fs-subhead);line-height:1.3}
.gl-try:not(.tap) .lrow-t{color:var(--label-2)}
/* The strip of the workout screen, under its own switch. */
.gl-strip-demo{position:relative;padding:12px 16px 14px}
.gl-strip-demo::before{content:'';position:absolute;top:0;inset-inline:16px 0;height:1px;background:var(--sep);transform:scaleY(.5)}
.gl-look{padding:12px 16px}
.gl-look .seg{width:100%}

/* The stage: a Lock Screen's wallpaper, the top of the screen for the island, the shade. */
.gl-stage{--gl-wall:#e4e7ed;--gl-mat:rgba(255,255,255,.82);--gl-ink:#0c0e12;--gl-ink-2:rgba(12,14,18,.62);--gl-btn:rgba(12,14,18,.08);
  border-radius:var(--r-xl);padding:14px 6px 8px;background:var(--gl-wall);display:flex;flex-direction:column;align-items:stretch;gap:10px;
  font-family:-apple-system,system-ui,sans-serif;min-height:228px;justify-content:flex-end;position:relative}
/* The card in its place: at the foot of the wallpaper, under the top of the screen for the island.
   .gl-fit keeps the tallest card drawn so far (GlancePreview), so the list under it stays put. */
.gl-fit{display:flex;flex-direction:column;justify-content:flex-end}
.gl-stage-island .gl-fit{justify-content:flex-start}
/* Another moment or surface: the whole card fades in. A part that joins a card already there (a
   chip, a button, the record line) fades and grows a touch; a part that leaves just goes. */
.gl-fit{animation:gl-in 160ms var(--ease,ease-out)}
@keyframes gl-in{from{opacity:0}}
.gl-settled :is(.gl-chip,.gl-btn,.gl-note,.gl-still,.gl-and-img,.gl-elapsed,.gl-since,.gl-bar,.gl-step,.gl-and-acts>span){transition:opacity 180ms cubic-bezier(.23,1,.32,1),transform 180ms cubic-bezier(.23,1,.32,1)}
@starting-style{.gl-settled :is(.gl-chip,.gl-btn,.gl-note,.gl-still,.gl-and-img,.gl-elapsed,.gl-since,.gl-bar,.gl-step,.gl-and-acts>span){opacity:0;transform:scale(.96)}}
@media (prefers-reduced-motion:reduce){
  @starting-style{.gl-settled :is(.gl-chip,.gl-btn,.gl-note,.gl-still,.gl-and-img,.gl-elapsed,.gl-since,.gl-bar,.gl-step,.gl-and-acts>span){transform:none}}
}
/* Switched off on this phone: the drawing steps back and says so. */
.gl-stage>:not(.gl-off){transition:opacity 200ms ease}
.gl-stage.off>:not(.gl-off){opacity:.4}
.gl-off{position:absolute;inset-inline:0;top:50%;transform:translateY(-50%);margin:auto;width:max-content;max-width:80%;padding:6px 16px;border-radius:99px;
  background:var(--surface);color:var(--label);font-size:var(--fs-subhead);font-weight:600;box-shadow:0 2px 10px rgba(0,0,0,.18)}
:root:not([data-theme="light"]) .gl-stage{--gl-wall:#151820;--gl-mat:rgba(44,46,52,.92);--gl-ink:#f2f4f8;--gl-ink-2:rgba(242,244,248,.62);--gl-btn:rgba(255,255,255,.12)}
.gl-stage-island{justify-content:flex-start;background:var(--surface-2);min-height:0}
.gl-stage-android{background:var(--surface-2);min-height:0;padding:12px}
.gl-stage-app{min-height:0;background:var(--bg);padding:0}
.gl-wall-time{align-self:center;font-size:3.25rem;line-height:1;font-weight:700;letter-spacing:-.02em;color:var(--gl-ink);opacity:.9;margin:4px 0 auto;font-variant-numeric:tabular-nums}

/* The Lock Screen: at most 160 points tall on the phone, so the same here. */
.gl-lock{box-sizing:border-box;max-height:160px;min-height:120px;padding:14px;border-radius:22px;background:var(--gl-mat);color:var(--gl-ink);
  display:flex;flex-direction:column;gap:6px;overflow:hidden}
.gl-top{display:flex;align-items:flex-start;gap:10px;min-width:0}
.gl-head{display:flex;flex-direction:column;min-width:0;flex:1}
.gl-title{font-size:1.0625rem;font-weight:600;line-height:1.25;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.gl-sub{font-size:.8125rem;line-height:1.3;color:var(--gl-ink-2);white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.gl-strong{color:var(--gl-ink);font-weight:600;font-variant-numeric:tabular-nums}
.gl-kicker{font-size:.6875rem;font-weight:600;line-height:1.2;color:var(--gl-ink-2)}
.gl-bigrow{display:flex;align-items:baseline;gap:10px;min-width:0}
.gl-bigrow .gl-sub{margin-inline-start:auto;flex:none}
.gl-big-long{font-size:1.25rem}
/* The numbers are never cut: the set's line beside them gives way first (flex:none here). */
.gl-big{flex:none;font-size:1.625rem;font-weight:700;line-height:1.1;letter-spacing:-.01em;font-variant-numeric:tabular-nums;white-space:nowrap;unicode-bidi:plaintext}
/* unicode-bidi:plaintext: "80 kg × 8" keeps its order in a right-to-left language, as the phone's
   own text does (the page's direction turned it into "kg × 8 80" in Arabic). */
.gl-bigline{display:flex;align-items:baseline;gap:8px;min-width:0;margin-top:2px}
.gl-bigline .gl-big{font-size:1.375rem}
.gl-bigline .gl-sub{min-width:0}
.gl-top-line{align-items:center}
.gl-top-line .gl-title{flex:1;min-width:0}
/* iOS's steppers: − and + beside the weight and the reps, in place of the big line. */
.gl-steps{display:flex;align-items:center;gap:6px;min-width:0}
.gl-step{display:inline-flex;align-items:center;gap:4px;flex:none}
.gl-step-btn{height:30px;min-width:30px;padding:0}
.gl-step-v{font-size:1.1875rem;font-weight:700;font-variant-numeric:tabular-nums;white-space:nowrap;letter-spacing:-.01em}
.gl-step-x{color:var(--gl-ink-2);font-weight:600;margin-inline-end:2px}
.gl-step-sub{margin-inline-start:auto;min-width:0}
.gl-since{display:inline-flex;align-items:center;gap:3px;margin-top:2px;font-size:.75rem;font-weight:600;color:var(--gl-ink-2);font-variant-numeric:tabular-nums}
.gl-primary.gl-icon-only{padding:0 12px}
.gl-timer{display:flex;flex-direction:column;flex:none}
.gl-timer.end{align-items:flex-end}
.gl-countdown{font-size:2.125rem;font-weight:700;line-height:1;letter-spacing:-.02em;font-variant-numeric:tabular-nums;color:var(--acc-ink)}
.gl-countdown.sm{font-size:1.375rem}
.gl-split{gap:16px;align-items:center}
.gl-elapsed{flex:none;display:inline-flex;align-items:center;gap:4px;font-size:.875rem;font-weight:600;font-variant-numeric:tabular-nums;color:var(--gl-ink-2)}
.gl-chips{display:flex;flex-wrap:nowrap;gap:4px 12px;min-width:0;overflow:hidden}
.gl-chip{flex:none;display:inline-flex;align-items:center;gap:4px;font-size:.8125rem;line-height:1.3;font-weight:500;color:var(--gl-ink-2);white-space:nowrap;font-variant-numeric:tabular-nums}
.gl-heart{color:#ff375f;font-size:.75rem}
/* The record hint shares the chips' line on the Lock Screen (WidgetViews.swift GlanceChips: one
   line, never two), in their type and colour. It is the part that gives way: the chips keep their
   words, the hint ends in an ellipsis, as the phone cuts it. */
.gl-note{flex:1 1 0;display:flex;align-items:center;gap:4px;min-width:0;font-size:.8125rem;line-height:1.3;font-weight:500;color:var(--gl-ink-2);white-space:nowrap;overflow:hidden}
.gl-note .icn{flex:none}
.gl-note span{min-width:0;overflow:hidden;text-overflow:ellipsis}
/* The same numbers where they are small: beside a rest's clock, in the island, in a stepper. Each
   is a text of its own on the phone, so it reads left to right in Arabic too ("kg × 8 80" before). */
.gl-strong,.gl-isl-big,.gl-step-v{unicode-bidi:plaintext}
/* Left to right inside, but still at the leading edge of a right-to-left card. */
[dir="rtl"] :is(.gl-big,.gl-strong,.gl-isl-big){text-align:right}
.gl-foot{display:flex;align-items:center;gap:8px;margin-top:auto;min-width:0}
.gl-bar{flex:1;min-width:24px;height:6px;border-radius:3px;background:var(--gl-btn);overflow:hidden}
.gl-bar i{display:block;height:100%;background:var(--acc);border-radius:3px}
.gl-count{font-size:.75rem;font-weight:600;color:var(--gl-ink-2);font-variant-numeric:tabular-nums;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;min-width:0;flex:0 1 auto}
.gl-fill{flex:1}
.gl-btns{display:flex;gap:6px;margin-inline-start:auto;flex:none}
.gl-btn:not(.gl-primary){padding:0 8px;min-width:34px}
.gl-btn{display:inline-flex;align-items:center;justify-content:center;gap:4px;height:34px;min-width:38px;padding:0 10px;border-radius:99px;box-sizing:border-box;
  font-size:.875rem;font-weight:600;background:var(--gl-btn);color:var(--acc-ink)}
.gl-btn-sub{font-size:.625rem;opacity:.8}
.gl-primary{background:var(--acc);color:var(--on-acc);padding:0 14px}
.gl-still{flex:none;border-radius:9px;overflow:hidden;background:#fff;display:block}
.gl-still img,.gl-and-img img{width:100%;height:100%;object-fit:contain;display:block}
/* No picture to show (a build without the media): a quiet tile with the picture glyph. */
.gl-still-none,.gl-and-img.gl-still-none{background:var(--gl-btn);color:var(--gl-ink-2);display:inline-flex;align-items:center;justify-content:center}

/* The Dynamic Island: black, white type, whatever the theme. */
.gl-cap{align-self:center;color:var(--label-2);font-size:var(--fs-footnote);line-height:1.3;text-align:center;font-family:inherit}
.gl-cap+.gl-pill,.gl-cap+.gl-island{margin-top:-6px}
.gl-island-wrap{display:flex;flex-direction:column;align-items:center;gap:12px;--gl-ink:#fff;--gl-ink-2:rgba(235,235,245,.62);--gl-btn:rgba(255,255,255,.14)}
.gl-pill{display:flex;align-items:center;gap:8px;width:236px;height:37px;padding:0 12px;border-radius:99px;background:#000;color:#fff;box-sizing:border-box}
.gl-pill-side{flex:1;display:flex;align-items:center;min-width:0;font-size:.8125rem;font-weight:700;font-variant-numeric:tabular-nums;color:var(--acc)}
.gl-pill-side.end{justify-content:flex-end}
.gl-cam{width:86px;height:24px;border-radius:99px;background:#111;flex:none}
.gl-island{width:100%;box-sizing:border-box;padding:16px 18px 14px;border-radius:44px;background:#000;color:#fff;display:flex;flex-direction:column;gap:8px}
.gl-isl-row{display:flex;align-items:flex-start;gap:12px}
.gl-isl-big{font-size:1.0625rem;font-weight:700;font-variant-numeric:tabular-nums;white-space:nowrap;flex:none}
.gl-island .gl-countdown{color:var(--acc)}
.gl-island .gl-btn{color:var(--acc)}
.gl-island .gl-primary{color:var(--on-acc)}

/* Android's notification: Material type, actions as words. */
.gl-android{padding:14px 16px 12px;border-radius:24px;background:var(--surface);color:var(--label);display:flex;flex-direction:column;gap:8px;font-family:Roboto,system-ui,sans-serif;--gl-btn:var(--surface-2)}
.gl-and-head{display:flex;align-items:center;gap:6px;font-size:.75rem;color:var(--label-2)}
.gl-and-head .icn{color:var(--acc-ink)}
.gl-and-clock{margin-inline-start:auto;font-variant-numeric:tabular-nums;color:var(--acc-ink);font-weight:600}
.gl-and-body{display:flex;gap:12px;align-items:center}
.gl-and-m{flex:1;min-width:0}
.gl-and-title{font-size:.9375rem;font-weight:600;line-height:1.3}
.gl-and-text{font-size:.875rem;color:var(--label-2);line-height:1.35;overflow-wrap:anywhere}
.gl-and-img{width:44px;height:44px;border-radius:50%;background:#fff;flex:none;display:block;overflow:hidden}
.gl-and-acts{display:flex;flex-wrap:wrap;gap:4px 20px;padding-top:2px;font-size:.875rem;font-weight:600;color:var(--acc-ink)}

/* The strip on the workout screen (components/LiveCard.jsx). */
.gl-card{padding:12px 14px;--gl-ink:var(--label);--gl-ink-2:var(--label-2)}
.gl-card-preview{margin:0}
.gl-strip{display:flex;flex-direction:column;gap:4px;min-width:0}
.gl-strip .gl-chips{flex-wrap:wrap}
.gl-strip-next{display:flex;flex-direction:column;min-width:0}
.gl-strip-name{font-size:var(--fs-subhead);font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.gl-strip-empty{margin:0;color:var(--label-2);font-size:var(--fs-footnote)}

/* ---------------------------------------------------------- brand lockup -- */
/* The openGym logo (components/BrandLogo.jsx, assets/logo): brand colours whatever the accent, the
   type 700 with tight tracking, the mark 1.07em high with its middle 0.36em over the baseline. */
.brand-lockup{display:inline-block;font-weight:700;letter-spacing:-.036em;line-height:1.1;white-space:nowrap;unicode-bidi:isolate;direction:ltr}
.brand-lockup-mark{display:inline-block;height:1.07em;width:calc(1.07em * 352 / 174);vertical-align:-.175em;margin-inline-end:.2em;fill:#a3e635}
.brand-lockup-open{color:#eef1f6}
.brand-lockup-gym{color:#a3e635}
:root[data-theme="light"] .brand-lockup-open{color:#12151b}

/* Add set / Warm-up / Remove: 44px tall, the leading glyph on the card's content edge; wrapped siblings share the same edge */
.wk-add{min-height:44px;margin-inline-start:-14px}
/* Money Manager: finance screens using the openGym primitives above. */
[hidden] { display:none !important; }
#app { max-width:560px; }
#tabbar { max-width:560px; margin-inline:auto; }
#tabbar button { min-width:0; min-height:45px; }
.mm-shared-context { margin-bottom:12px; }
.mm-page .card + .card, .mm-page .card + .group, .mm-page .group + .card { margin-top:12px; }
.mm-page .card { margin-bottom:0; }
.mm-page .hdr { align-items:center; }
.mm-card-head, .mm-between, .mm-actions { display:flex; align-items:center; gap:10px; }
.mm-card-head, .mm-between { justify-content:space-between; }
.mm-card-head h2, .mm-section h2, .mm-card-title { margin:0; color:var(--label); font-size:var(--fs-body); font-weight:600; text-transform:none; letter-spacing:var(--ls-body); }
.mm-card-head + *, .mm-between + .mm-gap { margin-top:12px; }
.mm-tile { flex:none; width:34px; height:34px; border-radius:9px; display:grid; place-items:center; background:var(--surface-2); color:var(--label); }
.mm-tile .icn { font-size:1.15rem; }
.mm-tile[data-color] { background:color-mix(in srgb,var(--mm-color,var(--acc)) 20%,var(--surface-2)); color:var(--mm-ink,var(--acc-ink)); }
[data-color="sky"] { --mm-color:var(--blue); --mm-ink:var(--blue); }
[data-color="orange"] { --mm-color:var(--orange); --mm-ink:var(--orange-ink); }
[data-color="violet"] { --mm-color:var(--purple); --mm-ink:var(--purple); }
[data-color="pink"] { --mm-color:var(--pink); --mm-ink:var(--pink); }
[data-color="red"] { --mm-color:var(--red); --mm-ink:var(--red-ink,var(--red)); }
[data-color="teal"] { --mm-color:var(--teal); --mm-ink:var(--teal-ink,var(--teal)); }
[data-color="gold"] { --mm-color:var(--yellow); --mm-ink:var(--gold-ink); }
:root[data-theme="light"] [data-color="violet"] { --mm-ink:#8944ab; }
:root[data-theme="light"] [data-color="sky"] { --mm-ink:#0062cc; }
:root[data-theme="light"] [data-color="pink"] { --mm-ink:#a70545; }
:root[data-theme="light"] [data-color="teal"] { --mm-ink:#007184; }
.mm-day-caption { min-height:27px; padding:4px 0; text-align:center; }
.mm-week-head { margin:-4px 0 2px; }
.mm-week-head .iconbtn { background:transparent; }
.week .wday { min-width:0; }
.week .wday .num { width:31px; height:31px; display:grid; place-items:center; margin:2px auto; }
.week .wday.on:not(.today) .num { border-radius:50%; background:var(--surface-3); font-weight:600; }
.mm-snapshot { display:flex; align-items:center; gap:12px; width:100%; min-height:58px; background:var(--surface-2); border-radius:var(--r); padding:10px 12px; text-align:start; }
.mm-snapshot:active { background:var(--surface-3); }
.mm-snapshot .mm-tile { background:var(--acc); color:var(--on-acc); }
.mm-snapshot .mm-cta { flex:none; padding:4px 8px; border-radius:7px; background:var(--acc-soft); color:var(--acc-ink); font-size:var(--fs-footnote); font-weight:600; }
.mm-snapshot-art { display:flex; flex:none; align-items:center; padding-inline-start:4px; }
.mm-snapshot-art .mm-mini { position:relative; margin-inline-start:-4px; transform:rotate(-9deg) translateY(3px); }
.mm-snapshot-art .mm-mini + .mm-mini { transform:rotate(9deg) translateY(-4px); }
.mm-mini { width:27px; height:27px; display:grid; place-items:center; flex:none; border-radius:8px; color:var(--mm-ink,var(--acc-ink)); background:color-mix(in srgb,var(--mm-color,var(--acc)) 20%,var(--surface-2)); }
.mm-mini .icn { font-size:16px; }
.mm-snapshot-art .mm-mini { box-shadow:0 0 0 1px var(--surface-2); }
.mm-balance-head { display:flex; justify-content:space-between; align-items:center; gap:9px; }
.mm-balance-head .iconbtn { background:var(--surface-2); }
.mm-wallet-art { position:relative; width:74px; height:52px; flex:none; color:var(--mm-ink,var(--acc-ink)); isolation:isolate; }
.mm-wallet-art::before { content:""; position:absolute; inset:6px; background:radial-gradient(ellipse,color-mix(in srgb,var(--mm-color,var(--acc)) 28%,transparent),transparent 72%); }
.mm-wallet-art .mm-mini { position:absolute; width:39px; height:29px; right:22px; bottom:11px; transform:rotate(-13deg); box-shadow:inset 0 0 0 1px color-mix(in srgb,var(--mm-color,var(--acc)) 16%,transparent); }
.mm-wallet-art .mm-mini + .mm-mini { right:8px; bottom:8px; transform:rotate(11deg); background:color-mix(in srgb,var(--mm-color,var(--acc)) 27%,var(--surface-2)); }
.mm-wallet-art > .icn { position:absolute; top:0; right:2px; font-size:17px; }
.mm-wallet-art.small { width:45px; height:34px; }
.mm-wallet-art.small .mm-mini { width:28px; height:23px; bottom:6px; right:16px; border-radius:6px; }
.mm-wallet-art.small .mm-mini + .mm-mini { right:4px; bottom:4px; }
.mm-wallet-art.small > .icn { display:none; }
.mm-hint.mm-cashflow-label { display:flex; align-items:center; gap:6px; }
.mm-cashflow-label .mm-mini { width:20px; height:20px; border-radius:6px; }
.mm-cashflow-label .icn { font-size:13px; }
.mm-budget-summary { background:var(--surface); background:linear-gradient(130deg,color-mix(in srgb,var(--yellow) 9%,var(--surface)),var(--surface) 68%); }
.mm-budget-summary .mm-card-head > .mm-actions { min-width:0; }
.mm-budget-shortcut { display:flex; gap:9px; align-items:center; padding:8px 0 4px; }
.mm-budget-shortcut + .mm-budget-shortcut { margin-top:1px; }
.mm-budget-shortcut .mm-pbar { margin-top:6px; height:5px; }
.mm-budget-shortcut .mm-hint { white-space:nowrap; }
.mm-budget-shortcut .mm-between { align-items:baseline; }
.mm-grow { min-width:0; flex:1; overflow-wrap:anywhere; }
.mm-meta, .mm-hint { display:block; font-size:var(--fs-footnote); color:var(--label-2); line-height:var(--lh-small); }
.mm-meta { margin-top:2px; }
.mm-value { font-size:clamp(1.7rem,8vw,2.4rem); line-height:1.12; font-weight:700; letter-spacing:-.04em; overflow-wrap:anywhere; }
.mm-token { color:var(--acc-ink); }
.mm-warning { color:var(--orange-ink,var(--orange)); }
.mm-income { color:var(--green-ink,var(--acc-ink)); }
.mm-danger { color:var(--red-ink,var(--red)); }
.mm-split { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); margin:13px -16px -16px; border-top:var(--hair) solid var(--sep); }
.mm-split > div { min-width:0; padding:12px 16px; overflow-wrap:anywhere; }
.mm-split > div + div { border-inline-start:var(--hair) solid var(--sep); }
.mm-split strong { display:block; margin-top:3px; font-size:var(--fs-title3); }
.mm-section { margin:18px 0 8px; padding:0 3px; }
.mm-block { background:var(--surface); border-radius:var(--r-card); overflow:hidden; }
.mm-row { display:flex; gap:10px; width:100%; align-items:center; min-height:59px; padding:10px 12px; text-align:start; }
.mm-row + .mm-row { border-top:var(--hair) solid var(--sep-op); }
.mm-tx-item + .mm-tx-item { border-top:var(--hair) solid var(--sep-op); }
.mm-label-filter { display:flex; align-items:center; gap:8px; }
.mm-label-filter .mm-picker { flex:1; min-width:0; }
.mm-label-chips { display:flex; flex-wrap:wrap; gap:3px 6px; min-width:0; }
.mm-tx-item .mm-label-chips { padding:0 12px 9px; }
.mm-label-chip { max-width:100%; min-height:32px; border-radius:999px; padding:4px 11px; background:var(--acc-soft); color:var(--acc-ink); font-size:var(--fs-footnote); text-align:start; overflow-wrap:anywhere; }
.mm-label-chip:active { background:var(--acc-line); }
.mm-entry-labels .mm-label-chip { display:inline-flex; flex:none; inline-size:max-content; align-items:center; gap:6px; }
.mm-entry-label-text { min-inline-size:0; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }
.mm-entry-labels .mm-label-chip > [aria-hidden=true] { flex:none; }
.mm-entry-label-suggestions .mm-label-chip[aria-pressed=false] { background:var(--surface-2); color:var(--label); }
.mm-entry-label-status:empty { display:none; }
.mm-read-note { white-space:pre-wrap; overflow-wrap:anywhere; }
button.mm-row:active { background:var(--surface-2); }
.mm-row .mm-amount { margin-inline-start:auto; font-size:var(--fs-subhead); font-weight:600; max-width:44%; text-align:end; overflow-wrap:anywhere; }
.mm-row .icn.mm-chev { color:var(--label-2); }
.mm-row-art { position:relative; flex:none; }
.mm-row-receipt { position:absolute; right:-3px; bottom:-3px; box-sizing:content-box; padding:2px; border-radius:4px; background:var(--surface); color:var(--acc-ink); font-size:11px; }
.mm-chart-preview { min-height:1.45em; margin-top:12px; }
.mm-bars { height:104px; display:flex; align-items:stretch; margin:5px 0 7px; background:repeating-linear-gradient(to top,var(--sep-op) 0 1px,transparent 1px 33.333%); }
.mm-chart-bar { flex:1; position:relative; min-width:0; display:flex; align-items:end; padding:4px 3px 0; border-radius:4px; }
.mm-chart-bar i { width:100%; min-height:2px; border-radius:4px 4px 2px 2px; background:var(--acc); opacity:.58; pointer-events:none; }
.mm-chart-bar:nth-child(even) i { opacity:.76; }
.mm-chart-bar:is(:focus-visible,[aria-pressed=true]) { background:var(--acc-soft); }
.mm-chart-bar:is(:focus-visible,[aria-pressed=true]) i { opacity:1; }
@media (hover:hover) { .mm-chart-bar:hover { background:var(--acc-soft); } .mm-chart-bar:hover i { opacity:1; } }
.mm-plot-caption { display:flex; justify-content:space-between; gap:8px; }
.mm-analytics-head { margin-bottom:13px; }
.mm-analytics-head h2 { font-size:var(--fs-title3); }
.mm-analytics-head .mm-hint { margin-top:3px; }
.mm-report-label-list, .mm-report-label-more, .mm-label-report > p { margin-top:10px; }
.mm-report-label { display:flex; gap:9px; align-items:center; width:100%; min-height:56px; padding:8px 3px; border-bottom:var(--hair) solid var(--sep); text-align:start; }
.mm-report-label:active { background:var(--surface-2); }
.mm-report-label .mm-amount { max-width:42%; overflow-wrap:anywhere; text-align:end; font-size:var(--fs-subhead); font-weight:600; }
.mm-report-label .mm-chev { color:var(--label-2); }
.mm-report-label-bar { display:block; height:4px; background:var(--surface-3); border-radius:4px; margin-top:5px; overflow:hidden; }
.mm-report-label-bar i { display:block; height:100%; background:var(--purple); border-radius:inherit; }
.mm-report-label-more summary { padding:8px 3px; color:var(--acc-ink); cursor:pointer; font-size:var(--fs-subhead); }
.mm-report-figures { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:8px; }
.mm-report-figure { padding:11px 10px; border-radius:12px; background:var(--surface-2); overflow-wrap:anywhere; }
.mm-report-figure strong { display:block; margin-top:5px; font-size:var(--fs-title3); }
.mm-compare-row { display:flex; min-height:51px; align-items:center; gap:9px; padding:7px 0; }
.mm-compare-row + .mm-compare-row { border-top:var(--hair) solid var(--sep); }
.mm-compare-values { min-width:0; max-width:55%; text-align:end; overflow-wrap:anywhere; }
.mm-flow-key { display:flex; flex-wrap:wrap; gap:8px 14px; color:var(--label-2); font-size:var(--fs-footnote); }
.mm-flow-key span { display:flex; gap:6px; align-items:center; }
.mm-flow-key i, .mm-flow-bar.income i { background:var(--green); }
.mm-flow-key i { width:8px; height:8px; border-radius:50%; }
.mm-flow-key span:nth-child(2) i, .mm-flow-bar.expense i { background:var(--orange); }
.mm-flow { gap:3px; height:120px; }
.mm-flow-pair { display:flex; flex:1; min-width:0; }
.mm-flow-bar { padding-inline:1px; }
.mm-heat-grid { display:grid; grid-template-columns:repeat(7,minmax(0,1fr)); gap:4px; }
.mm-heat-grid[aria-hidden] { margin-bottom:4px; color:var(--label-2); font-size:var(--fs-footnote); text-align:center; }
.mm-heat-day { display:grid; place-items:center; min-height:34px; border-radius:8px; font-size:var(--fs-footnote); font-variant-numeric:tabular-nums; background:var(--surface-2); background:color-mix(in srgb,var(--acc) var(--heat),var(--surface-2)); }
.mm-heat-day.high { color:var(--on-acc); font-weight:700; }
.mm-heat-day:is(:focus-visible,[aria-pressed=true]) { outline:2px solid var(--acc-ink); outline-offset:-2px; }
.mm-trend-plot { position:relative; height:132px; margin:5px 0 7px; background:repeating-linear-gradient(to top,var(--sep-op) 0 1px,transparent 1px 33.333%); }
.mm-trend-plot canvas { display:block; width:100%; height:100%; color:var(--acc-ink); }
.mm-trend-targets { display:grid; grid-auto-flow:column; grid-auto-columns:1fr; position:absolute; inset:0; }
.mm-trend-targets button { min-width:0; border-radius:5px; }
.mm-trend-targets button:is(:hover,:focus-visible) { background:var(--acc-soft); }
.mm-form .mm-panel-options { display:grid; }
.mm-form .mm-panel-option { position:relative; display:flex; align-items:center; min-height:54px; gap:10px; padding:6px 0; color:var(--label); font-size:var(--fs-subhead); cursor:pointer; }
.mm-panel-option + .mm-panel-option { border-top:var(--hair) solid var(--sep); }
.mm-panel-option input { position:absolute; opacity:0; }
.mm-panel-switch { flex:none; position:relative; width:40px; height:24px; border-radius:30px; background:var(--surface-3); }
.mm-panel-switch::after { content:""; position:absolute; inset:3px auto auto 3px; width:18px; height:18px; border-radius:50%; background:var(--label-2); }
.mm-panel-option input:checked + .mm-panel-switch { background:var(--acc); }
.mm-panel-option input:checked + .mm-panel-switch::after { inset-inline-start:19px; background:var(--on-acc); }
.mm-panel-option input:focus-visible + .mm-panel-switch { outline:2px solid var(--acc-ink); outline-offset:3px; }
.mm-settings-search { display:flex; align-items:center; gap:8px; padding-inline:12px; border-radius:var(--r-card); background:var(--surface-2); color:var(--label-2); }
.mm-settings-search .field { min-width:0; flex:1; padding-inline:0; background:transparent; }
.mm-profile-card { display:flex; align-items:center; gap:12px; width:100%; min-height:76px; margin:12px 0 16px; padding:12px; text-align:start; cursor:pointer; }
.mm-profile-card:is(:hover,:active) { background:var(--surface-2); }
.mm-profile-avatar { display:grid; place-items:center; flex:0 0 50px; height:50px; border-radius:50%; color:var(--acc-ink); background:var(--acc-soft); font-weight:700; }
.mm-profile-copy { display:grid; flex:1; min-width:0; gap:3px; }
.mm-profile-copy > * { overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }
.mm-filter { display:flex; flex-wrap:wrap; gap:8px; align-items:center; }
.mm-filter .mm-picker { flex:1; min-width:135px; }
.mm-filter .mm-picker-trigger { background:var(--surface-2); }
.mm-date-controls { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:10px; margin-top:10px; }
.mm-date-controls label { display:grid; gap:5px; min-width:0; font-size:var(--fs-footnote); color:var(--label-2); }
.mm-selection { margin:8px 0; }
.mm-select-circle { display:grid; place-items:center; flex:none; width:21px; height:21px; color:var(--acc-ink); }
.mm-select-circle:empty { border:1.5px solid var(--label-3); border-radius:50%; }
.mm-select-circle .icn { font-size:21px; }
.mm-empty { padding:17px 15px; color:var(--label-2); font-size:var(--fs-subhead); }
.mm-pbar { margin-top:10px; }
.mm-pbar i { background:var(--acc); }
.mm-pbar.over i { background:var(--orange); }
.mm-hint.mm-budget-caption { display:flex; flex-wrap:wrap; justify-content:space-between; gap:4px 12px; margin-top:6px; }
.mm-donut { display:grid; place-items:center; width:120px; aspect-ratio:1; flex:none; border-radius:50%; }
.mm-donut-core { width:82px; height:82px; border-radius:50%; display:grid; place-content:center; text-align:center; background:var(--surface); }
.mm-stats { display:flex; align-items:center; gap:16px; }
.mm-stat-line { display:flex; align-items:center; gap:6px; justify-content:space-between; font-size:var(--fs-subhead); }
.mm-stat-line + .mm-stat-line { margin-top:8px; }
button.mm-stat-line { width:100%; min-height:26px; padding:2px 4px; border-radius:5px; text-align:start; }
button.mm-stat-line:active { background:var(--surface-2); }
.mm-chart-details > .btn, .mm-chart-details > .mm-empty { margin-top:12px; }
.mm-chart-details .card { margin-bottom:0; }
.mm-sort-list { overflow:visible; }
.mm-sort-row { display:flex; position:relative; align-items:center; gap:9px; min-height:54px; padding:8px 10px; background:var(--surface); transition:transform var(--fast) var(--ease); }
.mm-sort-row + .mm-sort-row { border-top:var(--hair) solid var(--sep); }
.mm-sort-row:first-child { border-radius:var(--r-card) var(--r-card) 0 0; }
.mm-sort-row:last-child { border-radius:0 0 var(--r-card) var(--r-card); }
.mm-sort-row.mm-sort-dragging { z-index:2; transition:none; background:var(--surface-2); box-shadow:0 6px 14px #0005; }
.mm-sort-controls { display:flex; align-items:center; gap:5px; flex:none; }
.mm-sort-controls .iconbtn { width:30px; height:34px; background:var(--surface-2); }
.mm-sort-controls .iconbtn::before { inset:-4px -2px; }
.mm-sort-handle { cursor:grab; touch-action:none; }
.mm-stat-dot { width:8px; height:8px; flex:none; border-radius:50%; }
.mm-form { display:grid; gap:13px; }
.mm-form label, .mm-field-group { display:grid; align-content:start; gap:5px; min-width:0; color:var(--label-2); font-size:var(--fs-footnote); }
.mm-form .field { box-sizing:border-box; width:100%; min-width:0; min-height:44px; max-width:100%; }
.mm-date, .mm-entry-pair { --mm-control-height:48px; }
.mm-date { position:relative; display:flex; align-items:center; gap:7px; overflow:hidden; min-width:0; width:100%; height:var(--mm-control-height); padding:0 11px; border-radius:var(--r); background:var(--surface); color:var(--label); font-size:var(--fs-callout); }
.card .mm-date { background:var(--surface-2); }
.mm-date .icn { flex:none; color:var(--acc-ink); }
.mm-date-output { min-width:0; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
.mm-date:focus-within { box-shadow:inset 0 0 0 2px var(--acc); }
.mm-date input { position:absolute; inset:0; width:100%; max-width:100%; min-width:0; height:100%; min-height:0; margin:0; padding:0; border:0; opacity:0; font-size:16px; color-scheme:inherit; cursor:pointer; }
.mm-date input::-webkit-calendar-picker-indicator { position:absolute; inset:0; width:100%; height:100%; margin:0; padding:0; cursor:pointer; }
.mm-entry-pair .field { height:var(--mm-control-height); min-height:var(--mm-control-height); }
.mm-type-choices { display:grid; grid-auto-flow:column; grid-auto-columns:minmax(0,1fr); gap:3px; border:0; min-width:0; }
.mm-type-choices legend { padding:0; margin-bottom:5px; color:var(--label-2); font-size:var(--fs-footnote); }
.mm-type-choices label { position:relative; display:block; min-width:0; }
.mm-type-choices input { position:absolute; inset:0; opacity:0; width:100%; height:100%; }
.mm-type-choices label > span { display:flex; align-items:center; justify-content:center; gap:4px; min-height:46px; border-radius:var(--r); background:var(--surface); color:var(--label-2); font-size:var(--fs-footnote); font-weight:600; cursor:pointer; }
.mm-type-choices .icn { font-size:16px; }
.mm-type-choices input:checked + span { background:color-mix(in srgb,var(--mm-color,var(--acc)) 17%,var(--surface)); color:var(--mm-ink,var(--acc-ink)); box-shadow:inset 0 0 0 1px color-mix(in srgb,var(--mm-color,var(--acc)) 42%,transparent); }
.mm-type-choices input:focus-visible + span { outline:2px solid var(--acc); outline-offset:-2px; }
.mm-picker { display:block; min-width:0; }
.mm-picker-trigger.field { display:flex; align-items:center; gap:9px; min-height:48px; min-width:0; padding:7px 12px; color:var(--label); text-align:start; }
.mm-picker-trigger[disabled] { opacity:.5; cursor:default; }
.mm-picker-trigger .mm-mini { width:26px; height:26px; }
.mm-picker-value { flex:1; min-width:0; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }
.mm-picker-chevron { flex:none; color:var(--label-2); }
.mm-picker-swatch { display:block; flex:none; width:19px; height:19px; border-radius:50%; background:var(--mm-color,var(--acc)); }
.mm-accent-swatch[data-color="brand"] { --mm-color:var(--lime-accent); }
.mm-picker-sheet .lrow.mm-picker-option { min-height:49px; width:100%; text-align:start; }
.mm-picker-sheet .lrow-m { min-width:0; overflow-wrap:anywhere; }
.mm-picker-sheet .lrow[aria-pressed=true] { background:color-mix(in srgb,var(--acc) 10%,var(--surface)); }
.mm-picker-sheet .picker-search { padding-bottom:9px; }
.mm-picker-sheet .picker-search input { font-size:1rem; }
.mm-picker-footer { position:sticky; bottom:0; padding-top:10px; background:var(--bg-el); }
.mm-picker-footer .btn { width:100%; }
.mm-receipt-picker { position:relative; display:flex; align-items:center; min-height:58px; gap:10px; padding:8px 10px; border-radius:var(--r); background:var(--surface); overflow:hidden; color:var(--label); cursor:pointer; }
.mm-receipt-picker strong { display:block; font-size:var(--fs-subhead); font-weight:500; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }
.mm-receipt-picker input { position:absolute; inset:0; width:100%; height:100%; opacity:0; cursor:pointer; }
.mm-receipt-picker:focus-within { box-shadow:inset 0 0 0 2px var(--acc); }
.mm-receipt-preview { width:34px; height:34px; flex:none; border-radius:8px; object-fit:cover; background:var(--surface-2); }
.mm-form textarea { resize:vertical; }
.mm-form input[type="checkbox"] { width:19px; height:19px; accent-color:var(--acc); }
.mm-form details { padding:7px 10px; background:var(--surface-2); border-radius:var(--r); }
.mm-form summary { cursor:pointer; padding:5px 0; }
.mm-form label.mm-check { display:flex; align-items:center; gap:8px; min-height:35px; }
.mm-form .mm-error:not(:empty) { color:var(--red-ink,var(--red)); font-size:var(--fs-subhead); }
.mm-form .mm-error:empty { display:none; }
.mm-form .mm-error a { color:inherit; text-decoration:underline; }
.mm-storage-path { display:block; padding:12px; border-radius:var(--r); background:var(--surface); overflow-wrap:anywhere; user-select:text; }
.mm-grid2 { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:10px; }
.mm-form .mm-actions > .btn { flex:1; }
dialog.mm-sheet { position:fixed; inset:auto 0 0; margin:0 auto; width:100%; max-width:560px; max-height:min(90dvh,calc(100dvh - var(--sat) - 8px)); border:none; color:var(--label); padding-inline:var(--pad); }
dialog.mm-sheet:not(.mm-sheet-scrolled) { touch-action:pan-x pan-down pinch-zoom; }
dialog.mm-sheet::backdrop { background:rgba(0,0,0,.5); backdrop-filter:blur(2px); }
html:has(dialog[open]) { overflow:hidden; }
dialog.mm-sheet { padding-top:0; overscroll-behavior-y:none; }
.mm-sheet-handle { position:sticky; top:0; z-index:2; padding:8px 0; touch-action:none; cursor:grab; background:inherit; }
.mm-sheet-handle .grab { margin:0 auto; }
.mm-sheet-head { display:flex; justify-content:space-between; align-items:center; gap:8px; margin-bottom:13px; }
.mm-sheet-head h3 { margin:0; }
.mm-sheet-head h3:focus { outline:none; }
.mm-receipt { display:block; max-width:100%; max-height:320px; border-radius:var(--r); margin-top:7px; }
.mm-receipt + .mm-check { margin-top:8px; }
.mm-login { padding-top:clamp(22px,7vh,76px); }
.mm-login-top { display:flex; align-items:flex-start; justify-content:space-between; gap:12px; }
.login-language { position:relative; flex:none; z-index:8; }
.login-language-trigger { display:flex; align-items:center; justify-content:center; gap:5px; min-height:44px; padding:0 10px; border-radius:24px; background:var(--surface); color:var(--label); cursor:pointer; list-style:none; font-size:var(--fs-footnote); font-weight:600; }
.login-language-trigger svg { width:20px; height:20px; flex:none; }
.login-language-trigger[aria-expanded="true"] { background:var(--surface-2); color:var(--acc-ink); }
.login-language-trigger:focus-visible, .login-language-options :is(a,button):focus-visible { outline:2px solid var(--acc); outline-offset:2px; }
.login-language-options { position:absolute; inset-inline-end:0; top:calc(100% + 7px); display:grid; width:176px; padding:5px; background:var(--surface-2); border-radius:var(--r-card); box-shadow:0 8px 26px rgb(0 0 0 / 28%), 0 0 0 1px color-mix(in srgb,var(--label) 10%,transparent); }
.login-language-options[hidden] { display:none!important; }
.login-language-trigger, .login-language-options :is(a,button) { touch-action:manipulation; cursor:pointer; }
.login-language-options :is(a,button) { display:flex; align-items:center; justify-content:space-between; gap:12px; min-height:44px; padding:8px 12px; border-radius:var(--r-sm); color:var(--label); background:transparent; font:inherit; font-size:var(--fs-subhead); text-align:start; text-decoration:none; }
.login-language-options :is(a,button):hover { background:var(--surface); }
.login-language-options [aria-current="true"] { color:var(--acc-ink); background:var(--acc-soft); }
.login-language-options [aria-current="true"]::after { content:""; display:block; width:6px; height:11px; border:solid currentColor; border-width:0 2px 2px 0; transform:rotate(45deg); margin-inline-end:2px; }
.mm-login-emblem {
  position:relative; display:grid; place-items:center; width:108px; height:91px;
  margin-bottom:12px; color:var(--acc-ink);
}
.mm-login-emblem > span {
  display:grid; place-items:center; width:76px; height:76px; border-radius:24px;
  border:1px solid var(--acc-line); background:linear-gradient(135deg,var(--acc-soft),var(--surface));
  box-shadow:0 7px 35px var(--acc-soft); transform:rotate(-8deg);
}
.mm-login-emblem > span > .icn { width:37px; height:37px; }
.mm-login-emblem > .icn { position:absolute; inset-inline-end:3px; inset-block-start:4px; transform:rotate(12deg); }
.mm-login-emblem > .icn:last-child {
  inset-inline-end:4px; inset-block: auto 3px; width:17px; height:17px; color:var(--blue-ink,var(--blue));
}
.mm-login .mm-form label:not(.mm-check) { gap:7px; }
.mm-login input.field {
  min-height:47px; border:1px solid transparent; border-radius:var(--r);
  padding:10px 12px; background:var(--surface-2); color:var(--label);
  font-size:1rem; letter-spacing:normal;
}
.mm-login input.field:focus { box-shadow:none; }
.mm-login input.field:focus-visible { outline:2px solid var(--acc); outline-offset:3px; }
.mm-login .btn { margin-top:4px; }
.app-install-banner { margin-top:12px; padding:12px; }
.app-install-content { display:grid; grid-template-columns:46px minmax(0,1fr) auto; align-items:center; gap:10px; }
.app-install-content img { display:block; border-radius:12px; }
.app-install-copy { min-width:0; }
.card .app-install-copy h2 { margin:0; color:var(--label); font-size:var(--fs-body); font-weight:600; line-height:1.25; overflow-wrap:anywhere; }
.app-install-copy .mm-hint { margin:3px 0 0; line-height:1.35; }
.mm-login .app-install-action { margin-top:0; }
.btn.app-install-action { width:auto; min-height:44px; padding:8px 10px; gap:5px; white-space:nowrap; font-size:var(--fs-subhead); border-radius:var(--r-sm); }
.app-install-action .icn { width:17px; height:17px; flex:none; }
@media(max-width:400px) {
  .app-install-content { grid-template-columns:46px minmax(0,1fr); }
  .btn.app-install-action { grid-column:1/-1; width:100%; }
}
@media(display-mode:standalone) { .app-install-banner { display:none!important; } }
.mm-install { display:grid; gap:13px; }
.mm-install-icon { flex:none; border-radius:12px; }
.mm-install-steps { padding:12px 14px; border-radius:var(--r-card); background:var(--surface); }
.mm-install-steps h4 { font-size:var(--fs-body); margin-bottom:8px; }
.mm-install-steps ol { padding-inline-start:1.35rem; }
.mm-install-steps li { padding-inline-start:3px; margin-block:7px; color:var(--label-2); font-size:var(--fs-subhead); }
.mm-install-steps li:last-child { margin-bottom:0; }
.mm-source { display:block; margin:16px 3px 4px; color:var(--label-2); font-size:var(--fs-footnote); width:fit-content; }
.mm-app-switch { display:inline-flex; min-height:44px; margin-top:12px; }
.mm-release { margin:16px 3px 4px; color:var(--label-2); font-size:var(--fs-footnote); }
.mm-release a { color:inherit; text-decoration:underline; text-underline-offset:3px; }
.mm-release + .mm-source { margin-top:6px; }
.mm-source a { color:inherit; text-decoration:underline; text-underline-offset:.18em; }
#mm-pull-status { position:fixed; z-index:69; inset:calc(var(--sat) + 10px) 12px auto; width:fit-content; max-width:calc(100% - 24px);
  margin-inline:auto; padding:8px 14px; border:var(--hair) solid var(--sep); border-radius:999px; background:var(--surface-2);
  color:var(--label); font-size:var(--fs-footnote); text-align:center; box-shadow:0 4px 16px #0005; pointer-events:none; }
#mm-toast { position:fixed; z-index:70; bottom:calc(95px + var(--sab)); inset-inline:16px; width:fit-content; max-width:min(500px,calc(100% - 32px)); margin:auto; padding:11px 15px; border-radius:var(--r); background:var(--surface-raised); color:var(--label); box-shadow:0 3px 20px #0006; }
#app.mm-tab-swiping .mm-page { translate:var(--tab-swipe-offset) 0; animation:none; }
@media (prefers-reduced-motion:reduce) { #app.mm-tab-swiping .mm-page { translate:none; } }
@media (min-width:620px) { :root { --pad:20px; } #app { padding-top:calc(20px + var(--sat)); } }
@media (max-width:375px) { .mm-donut{width:93px} .mm-donut-core{width:66px;height:66px} .mm-stats{gap:10px} }
@media (max-width:355px) { .mm-snapshot{gap:8px} .mm-snapshot-art .mm-mini + .mm-mini{display:none} .mm-balance-head .mm-wallet-art{width:58px} .mm-wallet-art .mm-mini{right:16px} .mm-date{padding-inline:8px;gap:4px} }
@media (max-width:319px) { .mm-date > .icn{display:none} }
@media (prefers-reduced-motion:reduce) { .mm-sheet { animation:none; } }
</style>
</head>
<body class="no-tabbar">
<main id="app"><div class="page"><header class="hdr"><div><h1>Money Manager</h1><p class="sub" role="status"> <?= message('Загрузка…') ?></p></div></header></div></main>
<nav id="tabbar" aria-label="<?= message('Основная навигация') ?>" hidden></nav>
<dialog class="sheet mm-sheet" id="mm-dialog" aria-labelledby="mm-dialog-title" closedby="closerequest"></dialog>
<dialog class="sheet mm-sheet mm-picker-sheet kb-lift" id="mm-picker-dialog" aria-labelledby="mm-picker-title" closedby="closerequest"></dialog>
<div id="mm-pull-status" aria-hidden="true" hidden></div>
<div id="mm-toast" role="status" hidden></div>
<script type="module">
/* openGym: page-motion.js, sheet-dismiss.js, keyboard insets adapted for browsers, and selected icon paths. */
/* How a page arrives, like Settings on the iPhone: going one level deeper (a settings page from
   Settings) slides it in from the right, going back up slides the parent in from the left, and
   everything else (tabs, a fresh load) keeps the soft fade. Read at mount, from the path it
   replaces. */
export function pageMotion(from, to, navType) {
  // The tabs are the top level: Home is '/', not the parent of every other tab.
  if (!from || from === to || from === '/' || to === '/') return 'fade'
  const deeper = to.startsWith(from.endsWith('/') ? from : from + '/')
  const upper = from.startsWith(to.endsWith('/') ? to : to + '/')
  if (deeper && navType !== 'POP') return 'push'
  if (upper && navType === 'POP') return 'pop'
  return 'fade'
}
// When a pulled-down bottom sheet closes (components/Modals.jsx), as a pure rule with its tests.
//
// The exercise sheets hold long how-tos, and a pull that was meant to scroll them back up closed
// the sheet instead (#897): 90 px, or a 30 px flick, was enough. Now the release is judged the
// way iOS judges its own sheets: by where the gesture is going, not where the finger let go.
// The release velocity is projected forward (Apple's deceleration projection, the same one a
// scroll view uses), and the sheet closes only when that landing point is past a good part of
// its own height, after a pull that really travelled, moving down at the moment of release.
// Anything else springs back.

// Apple's projection from the Designing Fluid Interfaces sample: px/ms in, px out.
export const projectPx = (vyPxPerMs, rate = 0.998) => vyPxPerMs * rate / (1 - rate)

// The least the finger has to travel before a release can close the sheet at all.
export const MIN_PULL = 48
// How far the projection has to land: a share of the sheet, with a floor for small sheets.
export const landingFor = height => Math.max(160, 0.4 * (Number(height) > 0 ? height : 0))

/**
 * Whether a pull released `delta` px below where it started, moving `vy` px/ms (positive is down),
 * closes a sheet `height` px tall.
 */
export function dismissesOnRelease({ delta, vy, height }) {
  if (!(delta >= MIN_PULL)) return false
  // Moving back up at release is a change of mind, however far it went.
  if (vy < 0) return false
  // A slow, long pull lands where it was let go; a flick lands further on.
  return delta + projectPx(Math.min(vy, 4)) >= landingFor(height)
}

/**
 * Whether anything between the touched element and the sheet is scrolled away from its top:
 * then the pull belongs to that scroll, and the sheet stays where it is.
 */
export function scrolledAboveTop(target, sheet, tolerance = 0) {
  for (let el = target; el && el !== sheet?.parentNode; el = el.parentNode) {
    if (el.nodeType === 1 && el.scrollTop > tolerance) return true
    if (el === sheet) break
  }
  return false
}
/* How far the keyboard reaches up the layout viewport, and the height left above it. */
export function sheetKeyboardInsets(win) {
  const viewport = win.visualViewport
  const native = 0
  const vh = Math.max(0, viewport?.height || win.innerHeight)
  const visualBottom = (viewport?.offsetTop || 0) + vh
  const bottomInset = Math.max(0, win.innerHeight - visualBottom, native)
  const visualHeight = Math.max(0, Math.min(vh, win.innerHeight - native))
  return { bottomInset, visualHeight }
}

const upstreamIcons = {
  "house": "<path d=\"M3.5 10.7 12 3.8l8.5 6.9M5.9 9.4V19a1.4 1.4 0 0 0 1.4 1.4h9.4A1.4 1.4 0 0 0 18.1 19V9.4\" />",
  "calendar": "<rect x=\"3.4\" y=\"5.2\" width=\"17.2\" height=\"15.4\" rx=\"3.2\" /><path d=\"M8.2 3.4v3.4M15.8 3.4v3.4M3.4 10.2h17.2\" />",
  "chart": "<path d=\"M4.5 20.2V13M9.5 20.2V6.4M14.5 20.2v-5.1M19.5 20.2V9.6\" />",
  "magnifier": "<circle cx=\"11\" cy=\"11\" r=\"7\" /><path d=\"m20.5 20.5-4.4-4.4\" />",
  "gear": "<path d=\"M20.48 10.59 20.48 13.41 18.58 13.72 17.87 15.43 19 17 17 19 15.43 17.87 13.72 18.58 13.41 20.48 10.59 20.48 10.28 18.58 8.57 17.87 7 19 5 17 6.13 15.43 5.42 13.72 3.52 13.41 3.52 10.59 5.42 10.28 6.13 8.57 5 7 7 5 8.57 6.13 10.28 5.42 10.59 3.52 13.41 3.52 13.72 5.42 15.43 6.13 17 5 19 7 17.87 8.57 18.58 10.28Z\" /><circle cx=\"12\" cy=\"12\" r=\"3.1\" />",
  "clock": "<circle cx=\"12\" cy=\"12\" r=\"8.2\" /><path d=\"M12 7.4V12l3.1 1.9\" />",
  "target": "<circle cx=\"12\" cy=\"12\" r=\"8.2\" /><circle cx=\"12\" cy=\"12\" r=\"4.6\" /><circle cx=\"12\" cy=\"12\" r=\"1.1\" />",
  "shield": "<path d=\"M12 3.6 5 6.2v5.5c0 4 2.9 7.5 7 8.7 4.1-1.2 7-4.7 7-8.7V6.2Z\" />",
  "heart": "<path d=\"M12 20c-.4 0-.8-.1-1-.4l-6.2-6a4.6 4.6 0 0 1 0-6.6 4.4 4.4 0 0 1 6.2 0l1 1 1-1a4.4 4.4 0 0 1 6.2 0 4.6 4.6 0 0 1 0 6.6l-6.2 6c-.2.3-.6.4-1 .4Z\" />",
  "sparkles": "<path d=\"m8.4 3.8 1.1 2.9 2.9 1.1-2.9 1.1-1.1 2.9-1.1-2.9L4.4 7.8l2.9-1.1Z\" /><path d=\"m16.2 12.4.8 2.1 2.1.8-2.1.8-.8 2.1-.8-2.1-2.1-.8 2.1-.8Z\" />",
  "plus": "<path d=\"M12 5.2v13.6M5.2 12h13.6\" />",
  "checkCircle": "<circle cx=\"12\" cy=\"12\" r=\"8.2\" /><path d=\"m8.2 12.2 2.7 2.7 5.1-5.4\" />",
  "xmark": "<path d=\"M6.2 6.2 17.8 17.8M17.8 6.2 6.2 17.8\" />",
  "pencil": "<path d=\"M17.1 3.9a2.1 2.1 0 0 1 3 3l-9.9 9.9-4 1 1-4Z\" /><path d=\"m15.1 5.9 3 3\" />",
  "link": "<path d=\"M10.2 13.8a3.6 3.6 0 0 0 5.4.4l2.6-2.6a3.6 3.6 0 0 0-5.1-5.1l-1.5 1.5\" /><path d=\"M13.8 10.2a3.6 3.6 0 0 0-5.4-.4l-2.6 2.6a3.6 3.6 0 0 0 5.1 5.1l1.5-1.5\" />",
  "chevronRight": "<path d=\"m9.6 5.6 6.6 6.4-6.6 6.4\" />",
  "chevronLeft": "<path d=\"m14.4 5.6-6.6 6.4 6.6 6.4\" />",
  "chevronDown": "<path d=\"m5.6 9.4 6.4 6.2 6.4-6.2\" />",
  "chevronUp": "<path d=\"m5.6 14.6 6.4-6.2 6.4 6.2\" />",
  "list": "<path d=\"M8.4 6.6h11.2M8.4 12h11.2M8.4 17.4h11.2M4.6 6.6h.01M4.6 12h.01M4.6 17.4h.01\" />",
  "gift": "<rect x=\"4.4\" y=\"9.6\" width=\"15.2\" height=\"10.4\" rx=\"1.8\" /><path d=\"M3.8 9.6h16.4M12 9.6V20M12 9.6C10.9 6.8 7.6 5.4 6.8 7.3c-.6 1.6 1.9 2.3 5.2 2.3Zm0 0c1.1-2.8 4.4-4.2 5.2-2.3.6 1.6-1.9 2.3-5.2 2.3Z\" />",
  "moon": "<path d=\"M19.4 14.2A7.8 7.8 0 0 1 9.8 4.6a8.2 8.2 0 1 0 9.6 9.6Z\" />",
  "sun": "<circle cx=\"12\" cy=\"12\" r=\"4.4\" /><path d=\"M12 3.6v2M12 18.4v2M20.4 12h-2M5.6 12h-2M17.94 6.06l-1.42 1.42M7.48 16.52l-1.42 1.42M17.94 17.94l-1.42-1.42M7.48 7.48 6.06 6.06\" />",
  "download": "<path d=\"M12 3.8v11.4M7.6 11.2 12 15.6l4.4-4.4M4.6 19.4h14.8\" />",
  "camera": "<path d=\"M3.6 8.8a2 2 0 0 1 2-2h1.9l1.3-2.1h6.4l1.3 2.1h1.9a2 2 0 0 1 2 2v8.4a2 2 0 0 1-2 2H5.6a2 2 0 0 1-2-2Z\" /><circle cx=\"12\" cy=\"12.8\" r=\"3.3\" />",
  "swap": "<path d=\"M4.4 8.2h14.4M15.2 4.6l3.6 3.6-3.6 3.6M19.6 15.8H5.2M8.8 12.2l-3.6 3.6 3.6 3.6\" />"
};
const language = document.documentElement.lang;
const rememberAvailable = <?= rememberCookiePath() !== null ? 'true' : 'false' ?>;
const russian = {
  "Lime": "Лайм",
  "Blue": "Голубой",
  "Orange": "Оранжевый",
  "Purple": "Фиолетовый",
  "Pink": "Розовый",
  "Red": "Красный",
  "Teal": "Бирюзовый",
  "Yellow": "Жёлтый",
  "Expense": "Расход",
  "Income": "Доход",
  "Transfer": "Перевод",
  "Income and expenses": "Доходы и расходы",
  "Card": "Карта",
  "Cash": "Наличные",
  "Savings": "Накопления",
  "Credit": "Кредит",
  "Crypto wallet": "Криптокошелёк",
  "Once": "Один раз",
  "Weekly": "Раз в неделю",
  "Monthly": "Раз в месяц",
  "Yearly": "Раз в год",
  "Custom range": "Свой период",
  "Label": "Метка",
  "Groceries": "Продукты",
  "Electricity": "Электричество",
  "Water": "Вода",
  "Phone and internet": "Связь и интернет",
  "Subscriptions": "Подписки",
  "Restaurants": "Рестораны",
  "Repairs": "Ремонт",
  "Pets": "Питомцы",
  "Family and children": "Семья и дети",
  "Education": "Образование",
  "Pharmacy": "Аптека",
  "Fitness": "Спорт и фитнес",
  "Clothing": "Одежда",
  "Work": "Работа",
  "Public transport": "Общественный транспорт",
  "Fuel": "Топливо",
  "Cycling": "Велосипед",
  "Electronics": "Электроника",
  "Insurance": "Страхование",
  "Taxes and fees": "Налоги и сборы",
  "Dining": "Кафе",
  "Transport": "Транспорт",
  "Home expenses": "Дом",
  "Shopping": "Покупки",
  "Health": "Здоровье",
  "Entertainment": "Досуг",
  "Money": "Деньги",
  "Travel": "Поездки",
  "Gifts": "Подарки",
  "Miscellaneous": "Другое",
  "The server returned an incomplete response (HTTP ": "Сервер вернул неполный ответ (HTTP ",
  "The request failed.": "Запрос не выполнен.",
  "Source code · AGPL‑3.0": "Исходный код · AGPL‑3.0",
  "Wallet": "Кошелёк",
  "Expense chart": "График расходов",
  "Income chart": "График доходов",
  "This week": "Эта неделя",
  "Mon": "Пн",
  "Tue": "Вт",
  "Wed": "Ср",
  "Thu": "Чт",
  "Fri": "Пт",
  "Sat": "Сб",
  "Sun": "Вс",
  "Previous week": "Предыдущая неделя",
  "Next week": "Следующая неделя",
  "· Expenses": "· Расходы",
  "No transactions on this day": "За день операций нет",
  "Today": "Сегодня",
  "Daily transactions": "Операции за день",
  "First wallet": "Первый кошелёк",
  "Open": "Открыть",
  "Create": "Создать",
  "Total balance": "Общий баланс",
  "Shared wallet": "Общий кошелёк",
  "Show amounts": "Показать суммы",
  "Hide amounts": "Скрыть суммы",
  "Add exchange rates in Settings.": "Укажите курсы в настройках.",
  "Monthly income": "Доходы за месяц",
  "Monthly expenses": "Расходы за месяц",
  "Settings": "Настройки",
  "View statistics": "Открыть статистику",
  "Amounts are hidden": "Суммы скрыты",
  "Recent transactions": "Последние операции",
  "All": "Все",
  "Add your first income or expense.": "Добавьте первый доход или расход.",
  "No transactions found.": "Операции не найдены.",
  "All wallets": "Все кошельки",
  "All categories": "Все категории",
  "Category": "Категория",
  "Expenses": "Расходы",
  "Transfers": "Переводы",
  "From": "С даты",
  "To": "По дату",
  "Search": "Поиск",
  "Name, category, or #label": "Название, категория или #метка",
  "Actions": "Действия",
  "Done": "Готово",
  "Selected:": "Выбрано:",
  "Transactions": "Операции",
  "Income and expense history": "История доходов и расходов",
  "Select transactions": "Выбрать операции",
  "Rate needed": "Нужен курс",
  "Budgets": "Бюджеты",
  "All expenses": "Все расходы",
  "Edit budget": "Изменить бюджет",
  "Over budget by ": "Сверх лимита ",
  "Remaining: ": "Осталось ",
  "Exchange rate needed": "Нужен курс валюты",
  " / day": " / день",
  "Budget used": "Использовано от бюджета",
  "of": "из",
  "Spending limits": "Лимиты расходов",
  "New budget": "Новый бюджет",
  "No budgets yet.": "Бюджетов пока нет.",
  "Scheduled": "Запланировано",
  "Other": "Прочее",
  "No transactions in this period.": "За период операций нет.",
  "Statistics": "Статистика",
  "Income, expenses, and categories": "Доходы, расходы и категории",
  "Statistics wallet": "Кошелёк статистики",
  "Week": "Неделя",
  "Month": "Месяц",
  "Year": "Год",
  "This month": "Этот месяц",
  "Previous month": "Прошлый месяц",
  "This quarter": "Этот квартал",
  "Previous quarter": "Прошлый квартал",
  "This year": "Этот год",
  "Previous year": "Прошлый год",
  "Last 7 days": "Последние 7 дней",
  "Last 14 days": "Последние 14 дней",
  "Last 30 days": "Последние 30 дней",
  "Last 90 days": "Последние 90 дней",
  "Last 365 days": "Последние 365 дней",
  "All time": "Всё время",
  "Statistics period": "Период статистики",
  "By category": "По категориям",
  "Wallets": "Кошельки",
  "Cards, cash, and savings": "Карты, наличные и накопления",
  "Available wallets": "Доступные кошельки",
  "Add wallet": "Добавить кошелёк",
  "Create your first wallet.": "Создайте первый кошелёк.",
  "Archive": "Архив",
  "Back to wallets": "К кошелькам",
  "Edit wallet": "Изменить кошелёк",
  " · Archived": " · В архиве",
  "Add": "Добавить",
  "Balance": "Баланс",
  "Sharing": "Совместный доступ",
  "Invite": "Пригласить",
  "Link access": "Доступ по ссылке",
  "Only the owner has access.": "Доступ есть только у владельца.",
  "Upcoming and recurring payments": "Будущие платежи и повторения",
  "Back to Settings": "В настройки",
  "New scheduled payment": "Новый платёж",
  "Paused": "На паузе",
  "Completed": "Выполнено",
  "No scheduled payments yet.": "Запланированных платежей пока нет.",
  "No upcoming payments.": "Предстоящих платежей нет.",
  "Back to Budgets": "Назад к бюджетам",
  "App version": "Версия приложения",
  "Appearance and currency": "Внешний вид и валюта",
  "App accent": "Цвет приложения",
  "Theme, accent, and exchange rates": "Тема, цвет и курсы",
  "Change password": "Изменить пароль",
  "Change name": "Изменить имя",
  "Profile": "Профиль",
  "Keep me signed in": "Запомнить вход",
  "On for this browser": "Включено для этого браузера",
  "Off for this browser": "Выключено для этого браузера",
  "Keep me signed in on this device for 30 days": "Запоминать вход на этом устройстве 30 дней",
  "Signing out clears the remembered sign-in.": "Выход из аккаунта сбрасывает запомненный вход.",
  "Categories": "Категории",
  "Names, colours, and icons": "Названия, цвета и значки",
  "Scheduled transactions": "Запланированные операции",
  "Payments and recurring entries": "Платежи и повторения",
  "Data": "Данные",
  "Import, export, and backup": "Импорт, экспорт и резервная копия",
  "Sign out": "Выйти",
  "Guest access": "Гостевой доступ",
  "Back to Home": "На главную",
  "New category": "Новая категория",
  "Import and backups": "Импорт и резервные копии",
  "Import CSV": "Импорт CSV",
  "Bank statement or Spendee export": "Выписка или экспорт Spendee",
  "Export CSV": "Экспорт CSV",
  "All transactions for Excel": "Все операции для Excel",
  "Download backup": "Скачать резервную копию",
  "JSON with wallets, transactions, photos, and settings": "JSON с кошельками, операциями, фото и настройками",
  "Restore from JSON": "Восстановить из JSON",
  "Replace financial data with a backup": "Замена финансовых данных из копии",
  "Set up Money Manager": "Настройка приложения",
  "Personal finances": "Личные финансы",
  "Create a password": "Создайте пароль",
  "Password": "Пароль",
  "Save and sign in": "Сохранить и войти",
  "Sign in": "Войти",
  "Home": "Главная",
  "Selected: ": "Выбрано: ",
  "dd/mm/yyyy": "дд.мм.гггг",
  "Type": "Тип",
  "Receipt photo": "Фото чека",
  "Add a photo": "Добавить фото",
  "Camera or photo library": "Камера или галерея",
  "Close": "Закрыть",
  "Save": "Сохранить",
  "New transaction": "Новая операция",
  "This wallet is archived.": "Кошелёк находится в архиве.",
  "Amount": "Сумма",
  "Date": "Дата",
  "To wallet": "Куда",
  "Amount received": "Сумма получателю",
  "Name": "Название",
  "For example, groceries": "Например, супермаркет",
  "Labels": "Метки",
  "family, holiday": "семья, отпуск",
  "Selected labels": "Выбранные метки",
  "Saved labels": "Сохранённые метки",
  "Remove {label} from this entry": "Снять метку {label}",
  "The label list is too long.": "Список меток слишком длинный.",
  "Note": "Заметка",
  "Repeat": "Повторение",
  "Remove attached photo": "Удалить прикреплённое фото",
  "Attached receipt photo": "Фото прикреплённого чека",
  "Edit schedule": "Изменить план",
  "New schedule": "Новый план",
  "Edit transaction": "Изменить операцию",
  "Delete": "Удалить",
  "Amount · ": "Сумма · ",
  "New wallet": "Новый кошелёк",
  "For example, Cash": "Например, Наличные",
  "Currency": "Валюта",
  "Opening balance": "Начальный баланс",
  "Colour": "Цвет",
  "Archive wallet": "Убрать в архив",
  "Change category": "Изменить категорию",
  "Icon": "Значок",
  "For example, Groceries": "Например, Продукты",
  "Expense categories": "Категории расходов",
  "Limit": "Лимит",
  "Period": "Период",
  "Recurrence start date": "Дата начала повторения",
  "Start": "Начало",
  "End": "Конец",
  "Limit · ": "Лимит · ",
  "1 EUR in ": "1 EUR в ",
  "Theme": "Тема",
  "Dark": "Тёмная",
  "Light": "Светлая",
  "System": "Как в системе",
  "Accent": "Акцент",
  "Base currency": "Основная валюта",
  "Hide amounts on launch": "Скрывать суммы при открытии",
  "Enter the value of 1 EUR in each wallet currency for your total balance and reports.": "Укажите стоимость 1 EUR в валютах кошельков для общего баланса и отчётов.",
  "All exchange rates": "Все валютные курсы",
  "Select at least one transaction.": "Выберите операции.",
  "Bulk edit": "Групповое изменение",
  "Action": "Действие",
  "Add label": "Добавить метку",
  "Combine as a transfer": "Объединить в перевод",
  "Delete selected": "Удалить выбранные",
  "All selected transactions will be deleted.": "Будут удалены все выбранные операции.",
  "Choose an expense and an income entry in different wallets on the same day.": "Выберите расход и доход в разных кошельках за один день.",
  "Apply": "Применить",
  "Invite to wallet": "Пригласить в кошелёк",
  "Guest name or access label": "Имя или название доступа",
  "Anyone with the link can view and edit this wallet’s income and expenses.": "Получатель ссылки сможет просматривать и менять доходы и расходы этого кошелька.",
  "Create link": "Создать ссылку",
  "Wallet link": "Ссылка на кошелёк",
  "Access link": "Ссылка доступа",
  "Copy": "Скопировать",
  "CSV file": "Файл CSV",
  "Date and amount are required. Negative amounts are expenses. You can map the columns manually.": "Обязательные столбцы: дата и сумма. Отрицательная сумма — расход. Можно сопоставить столбцы выписки вручную.",
  "Import": "Импортировать",
  "The CSV contains an unclosed quote.": "В CSV осталась незакрытая кавычка.",
  "Check the CSV header and rows.": "Проверьте заголовок и строки CSV.",
  "The CSV must be smaller than 2.5 MB.": "CSV должен быть меньше 2,5 МБ.",
  "Column ": "Столбец ",
  "Skip": "Пропустить",
  "rows. Check the columns before importing.": "строк. Проверьте столбцы перед импортом.",
  "Map the required date and amount columns.": "Сопоставьте обязательные столбцы даты и суммы.",
  "Date and amount must use different columns.": "Выберите разные столбцы для даты и суммы.",
  "Preview import": "Предпросмотр импорта",
  "Detect columns again": "Распознать столбцы заново",
  "Save these columns and filters for this file format": "Запомнить столбцы и фильтры для этого формата",
  "Skip matching rows": "Пропустить подходящие строки",
  "Both conditions must match when two are set.": "Если заданы два условия, должны совпасть оба.",
  "Equals": "Равно",
  "Choose a column and a value for each filter.": "Укажите столбец и значение для каждого условия.",
  "Skip column": "Столбец для пропуска",
  "Based on the category column": "По столбцу категории",
  "Based on the name": "По названию",
  "Based on the note": "По заметке",
  "Based on past transactions": "По прошлым операциям",
  "Several categories match": "Подходят несколько категорий",
  "No category suggested": "Категория не определена",
  "Already imported": "Уже импортировано",
  "Possible duplicate": "Возможный дубль",
  "Include in the import": "Добавить при импорте",
  "In this import": "К импорту",
  "Skipped by filter": "Пропущено по фильтру",
  "Needs review": "Требует проверки",
  "Back to columns": "Вернуться к столбцам",
  "Previous": "Назад",
  "Next": "Далее",
  "Select at least one row to import.": "Отметьте хотя бы одну строку для импорта.",
  "The file contains no income or expenses to import.": "В файле нет доходов или расходов для импорта.",
  "Choose an image up to 20 MB.": "Выберите фото размером до 20 МБ.",
  "Choose a smaller image.": "Выберите фото меньшего размера.",
  "Tap to replace": "Нажмите, чтобы заменить",
  "Processing photo…": "Обработка фото…",
  "The photo will be attached. Enter the amount and date manually.": "Фото будет прикреплено. Укажите сумму и дату вручную.",
  "Check the detected amount and date.": "Проверьте распознанные сумму и дату.",
  "The photo will be attached. Enter the amount and date yourself.": "Фото будет прикреплено. Сумма и дата требуют ручного ввода.",
  "Current password": "Текущий пароль",
  "New password": "Новый пароль",
  "Set a new password": "Задать новый пароль",
  "Your administrator password": "Ваш пароль администратора",
  "Confirm new password": "Повторите новый пароль",
  "The user will be signed out on all devices and will need the new password to sign in again.": "Пользователь выйдет из аккаунта на всех устройствах. Для повторного входа потребуется новый пароль.",
  "User password updated.": "Пароль пользователя изменён.",
  "Link copied.": "Ссылка скопирована.",
  "Copy the selected link.": "Скопируйте выделенную ссылку.",
  "Delete transaction?": "Удалить операцию?",
  "This transaction will be removed from your history and totals.": "Операция исчезнет из истории и расчётов.",
  "Delete budget?": "Удалить бюджет?",
  "Your transaction history will be kept.": "История операций сохранится.",
  "Delete schedule?": "Удалить план?",
  "Existing transactions will remain in your history.": "Уже созданные операции останутся в истории.",
  "Revoke access?": "Отозвать доступ?",
  "The link will no longer grant access to this wallet.": "Получатель ссылки потеряет доступ к кошельку.",
  "Revoke": "Отозвать",
  "Sign out?": "Выйти?",
  "You’ll need your password or a guest link to sign in again.": "Для следующего входа потребуется пароль или гостевая ссылка.",
  "Backup file": "Резервная копия",
  "Replace current financial data and revoke guest links": "Заменить текущие финансовые данные и отозвать гостевые ссылки",
  "Restore": "Восстановить",
  "Confirm that you want to replace the current data.": "Подтвердите замену текущих данных.",
  "The backup must be smaller than 35 MB.": "Размер копии должен быть меньше 35 МБ.",
  "The file contains invalid JSON.": "Файл содержит некорректный JSON.",
  "Imported: ": "Импортировано: ",
  " · transfers skipped: ": " · переводов пропущено: ",
  "Saved.": "Сохранено.",
  "Language": "Язык",
  "App name": "Название приложения",
  "Cancel selection": "Отменить выбор",
  "Install app": "Установить приложение",
  "MyWorld Money on your Home Screen": "MyWorld Money на главном экране",
  "Open your finances with one tap.": "Открывайте свои финансы одним касанием.",
  "Install": "Установить",
  "Add Money Manager to your home screen": "Добавить Money Manager на главный экран",
  "Open this page in Safari and tap Share.": "Откройте страницу в Safari и нажмите «Поделиться».",
  "Choose Add to Home Screen.": "Выберите «На экран „Домой“».",
  "If shown, turn on Open as Web App, then tap Add.": "Если есть переключатель «Открывать как веб-приложение», включите его и нажмите «Добавить».",
  "Open this page in Chrome and tap the ⋮ menu.": "Откройте страницу в Chrome и нажмите ⋮.",
  "Choose Install app or Add to Home Screen, then confirm.": "Выберите «Установить приложение» или «Добавить на главный экран» и подтвердите.",
  "The app needs a connection to this server to view and save your finances.": "Чтобы просматривать и сохранять данные, приложению нужно подключение к серверу.",
  "Open this site over HTTPS to install it on a phone.": "Для установки на телефон откройте сайт по HTTPS.",
  "Sort categories": "Порядок категорий",
  "Sort A–Z": "По алфавиту",
  "Drag the handles to change the order.": "Перетащите категории за ручки, чтобы изменить порядок.",
  "Move up": "Переместить выше",
  "Move down": "Переместить ниже",
  "Drag to reorder": "Перетащить для сортировки",
  "Select a bar for details.": "Нажмите на столбец, чтобы увидеть подробности.",
  "Chart details": "Подробности графика",
  "View category breakdown": "Открыть разбивку по категориям",
  "View transactions": "Открыть операции",
  "Recent entries in this selection": "Последние операции в этой выборке",
  "Key figures": "Основные показатели",
  "Period comparison": "Сравнение периодов",
  "Cash flow": "Доходы и расходы по времени",
  "Balance history": "История баланса",
  "Spending calendar": "Календарь расходов",
  "Category breakdown": "Разбивка по категориям",
  "No-spend days": "Дни без расходов",
  "Daily spending": "Расходы в день",
  "Savings rate": "Доля сбережений",
  "Previous:": "Ранее:",
  "Select a day for details.": "Нажмите на день, чтобы увидеть подробности.",
  "Balance on this date": "Баланс на эту дату",
  "Customize statistics": "Настроить статистику",
  "Default period": "Период по умолчанию",
  "Cards and default period": "Карточки и период по умолчанию",
  "Display": "Отображение",
  "Finance management": "Управление финансами",
  "Data and access": "Данные и доступ",
  "Search settings": "Поиск по настройкам",
  "No matching settings.": "Ничего не найдено.",
  "All labels": "Все метки",
  "Filter by label": "Операции с меткой",
  "Manage labels": "Управление метками",
  "Find, rename, or remove labels": "Поиск, переименование и удаление меток",
  "No labels yet.": "Меток пока нет.",
  "Rename label": "Переименовать метку",
  "Remove label": "Удалить метку",
  "Remove label?": "Удалить метку?",
  "Remove {label} from all transactions and schedules?": "Удалить {label} из всех операций и запланированных платежей?",
  "View only": "Только просмотр",
  "Can edit": "Можно редактировать",
  "Anyone with the link can view this wallet’s income and expenses.": "Любой, у кого есть ссылка, может просматривать доходы и расходы этого кошелька.",
  "Anyone with the link can add, edit, and delete this wallet’s income and expenses.": "Любой, у кого есть ссылка, может добавлять, редактировать и удалять доходы и расходы этого кошелька.",
  "Transaction details": "Детали операции",
  "No labeled transactions in this period.": "За этот период нет операций с метками.",
  "Show more labels": "Показать ещё метки",
  "Transactions with several labels appear under each one.": "Операция с несколькими метками учитывается в каждой из них.",
  "Create account": "Создать аккаунт",
  "Your name": "Ваше имя",
  "Username": "Логин",
  "Back to sign in": "Вернуться ко входу",
  "Use 3 to 40 letters, numbers, dots, hyphens, or underscores for your username.": "В логине можно использовать от 3 до 40 латинских букв, цифр, точек, дефисов или подчёркиваний.",
  "Sign in or create an account to add this shared wallet.": "Войдите или создайте аккаунт, чтобы добавить общий кошелёк.",
  "Shared with you": "Доступные вам кошельки",
  "My account": "Мой аккаунт",
  "Remove from my account": "Убрать из моего аккаунта",
  "Remove shared wallet?": "Убрать общий кошелёк?",
  "You can add it again using an active sharing link.": "Вы сможете снова добавить его по действующей ссылке.",
  "Accounts": "Аккаунты",
  "Registration and account management": "Регистрация и управление аккаунтами",
  "Anyone can create an account.": "Зарегистрироваться может любой посетитель.",
  "Other accounts are paused while this mode is off.": "Пока режим выключен, вход для остальных аккаунтов приостановлен.",
  "Administrator": "Администратор",
  "Deletion pending": "Удаление не завершилось",
  "Multi-account mode": "Многопользовательский режим",
  "Change access": "Изменить доступ",
  "Enable multi-account mode": "Включить многопользовательский режим",
  "Registered accounts": "Зарегистрированные аккаунты",
  "You will sign in with this username and your current password.": "Для входа используйте этот логин и текущий пароль.",
  "Turning this off pauses registration and access for other accounts. Their data is kept.": "В выключенном режиме регистрация и вход для остальных приостановлены. Их данные сохраняются.",
  "Delete account?": "Удалить аккаунт?",
  "Delete the account {name} and all its financial data?": "Удалить аккаунт {name} и все его финансовые данные?",
  "Delete account": "Удалить аккаунт",
  "Sign in to add this shared wallet.": "Войдите, чтобы добавить общий кошелёк.",
  "Choose an option": "Выберите вариант",
  "Search options": "Поиск по списку",
  "No matching options.": "Ничего не найдено.",
  "Storage location": "Расположение файла",
  "Path to the JSON file on this server": "Путь к файлу JSON на сервере",
  "Your session expired. The form is still open.": "Сессия истекла. Введённые данные остались в форме.",
  "Data changed while this form was open. Check the latest entry before trying again.": "Данные изменились, пока форма была открыта. Проверьте актуальную запись перед повторным сохранением.",
  "Sign in in a new tab, then return to this form.": "Войдите в новой вкладке, затем вернитесь к этой форме.",
  "Pull down to refresh": "Потяните вниз для обновления",
  "Release to refresh": "Отпустите для обновления",
  "Refreshing…": "Обновляем…",
  "Data refreshed.": "Данные обновлены.",
  "Updating the app…": "Обновляем приложение…",
  "Could not refresh data. Please try again.": "Не удалось обновить данные. Попробуйте ещё раз."
};
const latvian = {
  "Lime": "Laima zaļa",
  "Blue": "Zila",
  "Orange": "Oranža",
  "Purple": "Violeta",
  "Pink": "Rozā",
  "Red": "Sarkana",
  "Teal": "Zilganzaļa",
  "Yellow": "Dzeltena",
  "Expense": "Izdevums",
  "Income": "Ienākumi",
  "Transfer": "Pārskaitījums",
  "Income and expenses": "Ienākumi un izdevumi",
  "Card": "Karte",
  "Cash": "Skaidra nauda",
  "Savings": "Uzkrājumi",
  "Credit": "Kredīts",
  "Crypto wallet": "Kriptovalūtas maks",
  "Once": "Vienreiz",
  "Weekly": "Katru nedēļu",
  "Monthly": "Katru mēnesi",
  "Yearly": "Katru gadu",
  "Custom range": "Pielāgots periods",
  "Label": "Atzīme",
  "Groceries": "Pārtika",
  "Electricity": "Elektrība",
  "Water": "Ūdens",
  "Phone and internet": "Sakari un internets",
  "Subscriptions": "Abonementi",
  "Restaurants": "Restorāni",
  "Repairs": "Remonts",
  "Pets": "Mājdzīvnieki",
  "Family and children": "Ģimene un bērni",
  "Education": "Izglītība",
  "Pharmacy": "Aptieka",
  "Fitness": "Sports un fitness",
  "Clothing": "Apģērbs",
  "Work": "Darbs",
  "Public transport": "Sabiedriskais transports",
  "Fuel": "Degviela",
  "Cycling": "Velobraukšana",
  "Electronics": "Elektronika",
  "Insurance": "Apdrošināšana",
  "Taxes and fees": "Nodokļi un nodevas",
  "Dining": "Ēšana ārpus mājām",
  "Transport": "Transports",
  "Home expenses": "Mājokļa izdevumi",
  "Shopping": "Iepirkšanās",
  "Health": "Veselība",
  "Entertainment": "Izklaide",
  "Money": "Nauda",
  "Travel": "Ceļojumi",
  "Gifts": "Dāvanas",
  "Miscellaneous": "Dažādi",
  "The server returned an incomplete response (HTTP ": "Serveris atgrieza nepilnīgu atbildi (HTTP ",
  "The request failed.": "Pieprasījums neizdevās.",
  "Source code · AGPL‑3.0": "Pirmkods · AGPL‑3.0",
  "Wallet": "Maks",
  "Expense chart": "Izdevumu diagramma",
  "Income chart": "Ienākumu diagramma",
  "This week": "Šī nedēļa",
  "Mon": "Pr",
  "Tue": "Ot",
  "Wed": "Tr",
  "Thu": "Ce",
  "Fri": "Pk",
  "Sat": "Se",
  "Sun": "Sv",
  "Previous week": "Iepriekšējā nedēļa",
  "Next week": "Nākamā nedēļa",
  "· Expenses": "· Izdevumi",
  "No transactions on this day": "Šajā dienā nav darījumu",
  "Today": "Šodien",
  "Daily transactions": "Dienas darījumi",
  "First wallet": "Pirmais maks",
  "Open": "Atvērt",
  "Create": "Izveidot",
  "Total balance": "Kopējais atlikums",
  "Shared wallet": "Koplietots maks",
  "Show amounts": "Rādīt summas",
  "Hide amounts": "Slēpt summas",
  "Add exchange rates in Settings.": "Pievienojiet valūtu kursus iestatījumos.",
  "Monthly income": "Mēneša ienākumi",
  "Monthly expenses": "Mēneša izdevumi",
  "Settings": "Iestatījumi",
  "View statistics": "Skatīt statistiku",
  "Amounts are hidden": "Summas ir paslēptas",
  "Recent transactions": "Pēdējie darījumi",
  "All": "Visi",
  "Add your first income or expense.": "Pievienojiet pirmo ienākumu vai izdevumu.",
  "No transactions found.": "Darījumi nav atrasti.",
  "All wallets": "Visi maki",
  "All categories": "Visas kategorijas",
  "Category": "Kategorija",
  "Expenses": "Izdevumi",
  "Transfers": "Pārskaitījumi",
  "From": "No",
  "To": "Līdz",
  "Search": "Meklēt",
  "Name, category, or #label": "Nosaukums, kategorija vai #atzīme",
  "Actions": "Darbības",
  "Done": "Gatavs",
  "Selected:": "Atlasīts:",
  "Transactions": "Darījumi",
  "Income and expense history": "Ienākumu un izdevumu vēsture",
  "Select transactions": "Atlasīt darījumus",
  "Rate needed": "Vajadzīgs valūtas kurss",
  "Budgets": "Budžeti",
  "All expenses": "Visi izdevumi",
  "Edit budget": "Rediģēt budžetu",
  "Over budget by ": "Budžets pārsniegts par ",
  "Remaining: ": "Atlicis: ",
  "Exchange rate needed": "Norādiet valūtas kursu",
  " / day": " dienā",
  "Budget used": "Izmantotā budžeta daļa",
  "of": "no",
  "Spending limits": "Tēriņu limiti",
  "New budget": "Jauns budžets",
  "No budgets yet.": "Vēl nav budžetu.",
  "Scheduled": "Plānotie maksājumi",
  "Other": "Citi",
  "No transactions in this period.": "Šajā periodā nav darījumu.",
  "Statistics": "Statistika",
  "Income, expenses, and categories": "Ienākumi, izdevumi un kategorijas",
  "Statistics wallet": "Statistikas maks",
  "Week": "Nedēļa",
  "Month": "Mēnesis",
  "Year": "Gads",
  "This month": "Šis mēnesis",
  "Previous month": "Iepriekšējais mēnesis",
  "This quarter": "Šis ceturksnis",
  "Previous quarter": "Iepriekšējais ceturksnis",
  "This year": "Šis gads",
  "Previous year": "Iepriekšējais gads",
  "Last 7 days": "Pēdējās 7 dienas",
  "Last 14 days": "Pēdējās 14 dienas",
  "Last 30 days": "Pēdējās 30 dienas",
  "Last 90 days": "Pēdējās 90 dienas",
  "Last 365 days": "Pēdējās 365 dienas",
  "All time": "Viss periods",
  "Statistics period": "Statistikas periods",
  "By category": "Pa kategorijām",
  "Wallets": "Maki",
  "Cards, cash, and savings": "Kartes, skaidra nauda un uzkrājumi",
  "Available wallets": "Pieejamie maki",
  "Add wallet": "Pievienot maku",
  "Create your first wallet.": "Izveidojiet pirmo maku.",
  "Archive": "Arhīvs",
  "Back to wallets": "Atpakaļ pie makiem",
  "Edit wallet": "Rediģēt maku",
  " · Archived": " · Arhivēts",
  "Add": "Pievienot",
  "Balance": "Atlikums",
  "Sharing": "Koplietošana",
  "Invite": "Uzaicināt",
  "Link access": "Piekļuve ar saiti",
  "Only the owner has access.": "Piekļuve ir tikai īpašniekam.",
  "Upcoming and recurring payments": "Gaidāmie un regulārie maksājumi",
  "Back to Settings": "Atpakaļ uz iestatījumiem",
  "New scheduled payment": "Jauns plānotais maksājums",
  "Paused": "Apturēts",
  "Completed": "Pabeigts",
  "No scheduled payments yet.": "Vēl nav plānoto maksājumu.",
  "No upcoming payments.": "Nav gaidāmu maksājumu.",
  "Back to Budgets": "Atpakaļ uz budžetiem",
  "App version": "Lietotnes versija",
  "Appearance and currency": "Izskats un valūta",
  "App accent": "Lietotnes akcenta krāsa",
  "Theme, accent, and exchange rates": "Tēma, akcenta krāsa un valūtu kursi",
  "Change password": "Mainīt paroli",
  "Change name": "Mainīt vārdu",
  "Profile": "Profils",
  "Keep me signed in": "Saglabāt pierakstīšanos",
  "On for this browser": "Ieslēgts šajā pārlūkā",
  "Off for this browser": "Izslēgts šajā pārlūkā",
  "Keep me signed in on this device for 30 days": "Saglabāt pierakstīšanos šajā ierīcē 30 dienas",
  "Signing out clears the remembered sign-in.": "Izrakstoties saglabātā pierakstīšanās tiek dzēsta.",
  "Categories": "Kategorijas",
  "Names, colours, and icons": "Nosaukumi, krāsas un ikonas",
  "Scheduled transactions": "Plānotie darījumi",
  "Payments and recurring entries": "Maksājumi un atkārtoti ieraksti",
  "Data": "Dati",
  "Import, export, and backup": "Imports, eksports un rezerves kopijas",
  "Sign out": "Izrakstīties",
  "Guest access": "Viesa piekļuve",
  "Back to Home": "Atpakaļ uz sākumu",
  "New category": "Jauna kategorija",
  "Import and backups": "Imports un rezerves kopijas",
  "Import CSV": "Importēt CSV",
  "Bank statement or Spendee export": "Bankas izraksts vai Spendee eksports",
  "Export CSV": "Eksportēt CSV",
  "All transactions for Excel": "Visi darījumi darbam programmā Excel",
  "Download backup": "Lejupielādēt rezerves kopiju",
  "JSON with wallets, transactions, photos, and settings": "JSON fails ar makiem, darījumiem, fotoattēliem un iestatījumiem",
  "Restore from JSON": "Atjaunot no JSON",
  "Replace financial data with a backup": "Aizstāt finanšu datus ar rezerves kopiju",
  "Set up Money Manager": "Iestatiet Money Manager",
  "Personal finances": "Personīgās finanses",
  "Create a password": "Izveidojiet paroli",
  "Password": "Parole",
  "Save and sign in": "Saglabāt un pierakstīties",
  "Sign in": "Pierakstīties",
  "Home": "Sākums",
  "Selected: ": "Atlasīts: ",
  "dd/mm/yyyy": "dd.mm.gggg.",
  "Type": "Veids",
  "Receipt photo": "Čeka fotoattēls",
  "Add a photo": "Pievienot fotoattēlu",
  "Camera or photo library": "Kamera vai fotoattēlu bibliotēka",
  "Close": "Aizvērt",
  "Save": "Saglabāt",
  "New transaction": "Jauns darījums",
  "This wallet is archived.": "Šis maks ir arhivēts.",
  "Amount": "Summa",
  "Date": "Datums",
  "To wallet": "Saņēmēja maks",
  "Amount received": "Saņemtā summa",
  "Name": "Nosaukums",
  "For example, groceries": "Piemēram, pārtikas pirkums",
  "Labels": "Atzīmes",
  "family, holiday": "ģimene, atvaļinājums",
  "Selected labels": "Izvēlētās atzīmes",
  "Saved labels": "Saglabātās atzīmes",
  "Remove {label} from this entry": "Noņemt atzīmi {label} no šī darījuma",
  "The label list is too long.": "Atzīmju saraksts ir pārāk garš.",
  "Note": "Piezīme",
  "Repeat": "Atkārtot",
  "Remove attached photo": "Noņemt pievienoto fotoattēlu",
  "Attached receipt photo": "Pievienotais čeka fotoattēls",
  "Edit schedule": "Rediģēt plānoto maksājumu",
  "New schedule": "Jauns plānotais maksājums",
  "Edit transaction": "Rediģēt darījumu",
  "Delete": "Dzēst",
  "Amount · ": "Summa · ",
  "New wallet": "Jauns maks",
  "For example, Cash": "Piemēram, Skaidra nauda",
  "Currency": "Valūta",
  "Opening balance": "Sākuma atlikums",
  "Colour": "Krāsa",
  "Archive wallet": "Arhivēt maku",
  "Change category": "Mainīt kategoriju",
  "Icon": "Ikona",
  "For example, Groceries": "Piemēram, Pārtika",
  "Expense categories": "Izdevumu kategorijas",
  "Limit": "Limits",
  "Period": "Periods",
  "Recurrence start date": "Atkārtojumu sākuma datums",
  "Start": "Sākums",
  "End": "Beigas",
  "Limit · ": "Limits · ",
  "1 EUR in ": "1 EUR valūtā ",
  "Theme": "Tēma",
  "Dark": "Tumša",
  "Light": "Gaiša",
  "System": "Sistēmas iestatījums",
  "Accent": "Akcenta krāsa",
  "Base currency": "Pamatvalūta",
  "Hide amounts on launch": "Startējot slēpt summas",
  "Enter the value of 1 EUR in each wallet currency for your total balance and reports.": "Norādiet 1 EUR vērtību katra maka valūtā, lai aprēķinātu kopējo atlikumu un pārskatus.",
  "All exchange rates": "Visi valūtu kursi",
  "Select at least one transaction.": "Atlasiet vismaz vienu darījumu.",
  "Bulk edit": "Rediģēt atlasītos",
  "Action": "Darbība",
  "Add label": "Pievienot atzīmi",
  "Combine as a transfer": "Apvienot pārskaitījumā",
  "Delete selected": "Dzēst atlasītos",
  "All selected transactions will be deleted.": "Visi atlasītie darījumi tiks dzēsti.",
  "Choose an expense and an income entry in different wallets on the same day.": "Izvēlieties vienas dienas izdevumu un ienākumu divos dažādos makos.",
  "Apply": "Lietot",
  "Invite to wallet": "Uzaicināt koplietot maku",
  "Guest name or access label": "Viesa vārds vai piekļuves nosaukums",
  "Anyone with the link can view and edit this wallet’s income and expenses.": "Ikviens, kam ir saite, var skatīt un labot šī maka ienākumus un izdevumus.",
  "Create link": "Izveidot saiti",
  "Wallet link": "Maka saite",
  "Access link": "Piekļuves saite",
  "Copy": "Kopēt",
  "CSV file": "CSV fails",
  "Date and amount are required. Negative amounts are expenses. You can map the columns manually.": "Datums un summa ir obligāti. Negatīvas summas ir izdevumi. Kolonnas varat norādīt manuāli.",
  "Import": "Importēt",
  "The CSV contains an unclosed quote.": "CSV failā trūkst noslēdzošās pēdiņas.",
  "Check the CSV header and rows.": "Pārbaudiet CSV galveni un rindas.",
  "The CSV must be smaller than 2.5 MB.": "CSV failam jābūt mazākam par 2,5 MB.",
  "Column ": "Kolonna ",
  "Skip": "Izlaist",
  "rows. Check the columns before importing.": "rindas. Pirms importēšanas pārbaudiet kolonnas.",
  "Map the required date and amount columns.": "Norādiet nepieciešamās datuma un summas kolonnas.",
  "Date and amount must use different columns.": "Datumam un summai norādiet atšķirīgas kolonnas.",
  "Preview import": "Priekšskatīt importu",
  "Detect columns again": "Noteikt kolonnas vēlreiz",
  "Save these columns and filters for this file format": "Saglabāt kolonnas un filtrus šim faila formātam",
  "Skip matching rows": "Izlaist nosacījumiem atbilstošās rindas",
  "Both conditions must match when two are set.": "Ja norādīti divi nosacījumi, jāizpildās abiem.",
  "Equals": "Vienāds ar",
  "Choose a column and a value for each filter.": "Katram filtram izvēlieties kolonnu un vērtību.",
  "Skip column": "Kolonna filtrēšanai",
  "Based on the category column": "Pēc kategorijas kolonnas",
  "Based on the name": "Pēc nosaukuma",
  "Based on the note": "Pēc piezīmes",
  "Based on past transactions": "Pēc iepriekšējiem darījumiem",
  "Several categories match": "Atbilst vairākas kategorijas",
  "No category suggested": "Kategorija nav noteikta",
  "Already imported": "Jau importēts",
  "Possible duplicate": "Iespējams dublikāts",
  "Include in the import": "Iekļaut importā",
  "In this import": "Importēšanai",
  "Skipped by filter": "Izlaistas pēc filtra",
  "Needs review": "Jāpārbauda",
  "Back to columns": "Atpakaļ pie kolonnām",
  "Previous": "Atpakaļ",
  "Next": "Tālāk",
  "Select at least one row to import.": "Atlasiet vismaz vienu importējamo rindu.",
  "The file contains no income or expenses to import.": "Failā nav importējamu ienākumu vai izdevumu.",
  "Choose an image up to 20 MB.": "Izvēlieties attēlu līdz 20 MB.",
  "Choose a smaller image.": "Izvēlieties mazāku attēlu.",
  "Tap to replace": "Pieskarieties, lai aizstātu",
  "Processing photo…": "Apstrādā fotoattēlu…",
  "The photo will be attached. Enter the amount and date manually.": "Fotoattēls tiks pievienots. Ievadiet summu un datumu manuāli.",
  "Check the detected amount and date.": "Pārbaudiet atpazīto summu un datumu.",
  "The photo will be attached. Enter the amount and date yourself.": "Fotoattēls tiks pievienots. Ievadiet summu un datumu manuāli.",
  "Current password": "Pašreizējā parole",
  "New password": "Jaunā parole",
  "Set a new password": "Iestatīt jaunu paroli",
  "Your administrator password": "Jūsu administratora parole",
  "Confirm new password": "Atkārtojiet jauno paroli",
  "The user will be signed out on all devices and will need the new password to sign in again.": "Lietotājs tiks izrakstīts visās ierīcēs. Lai pierakstītos atkārtoti, būs jāizmanto jaunā parole.",
  "User password updated.": "Lietotāja parole nomainīta.",
  "Link copied.": "Saite nokopēta.",
  "Copy the selected link.": "Nokopējiet atlasīto saiti.",
  "Delete transaction?": "Vai dzēst darījumu?",
  "This transaction will be removed from your history and totals.": "Šis darījums tiks noņemts no vēstures un kopsummām.",
  "Delete budget?": "Vai dzēst budžetu?",
  "Your transaction history will be kept.": "Darījumu vēsture tiks saglabāta.",
  "Delete schedule?": "Vai dzēst plānoto maksājumu?",
  "Existing transactions will remain in your history.": "Jau izveidotie darījumi paliks vēsturē.",
  "Revoke access?": "Vai atsaukt piekļuvi?",
  "The link will no longer grant access to this wallet.": "Saite vairs nenodrošinās piekļuvi šim makam.",
  "Revoke": "Atsaukt",
  "Sign out?": "Vai izrakstīties?",
  "You’ll need your password or a guest link to sign in again.": "Lai pierakstītos atkārtoti, būs vajadzīga parole vai viesa saite.",
  "Backup file": "Rezerves kopijas fails",
  "Replace current financial data and revoke guest links": "Aizstāt pašreizējos finanšu datus un atsaukt viesu saites",
  "Restore": "Atjaunot",
  "Confirm that you want to replace the current data.": "Apstipriniet pašreizējo datu aizstāšanu.",
  "The backup must be smaller than 35 MB.": "Rezerves kopijai jābūt mazākai par 35 MB.",
  "The file contains invalid JSON.": "Failā ir nederīgi JSON dati.",
  "Imported: ": "Importēts: ",
  " · transfers skipped: ": " · izlaisti pārskaitījumi: ",
  "Saved.": "Saglabāts.",
  "Language": "Valoda",
  "App name": "Lietotnes nosaukums",
  "Cancel selection": "Atcelt atlasi",
  "Install app": "Instalēt lietotni",
  "MyWorld Money on your Home Screen": "MyWorld Money sākuma ekrānā",
  "Open your finances with one tap.": "Atveriet savas finanses ar vienu pieskārienu.",
  "Install": "Instalēt",
  "Add Money Manager to your home screen": "Pievienojiet Money Manager sākuma ekrānam",
  "Open this page in Safari and tap Share.": "Atveriet šo lapu pārlūkā Safari un pieskarieties kopīgošanas pogai.",
  "Choose Add to Home Screen.": "Izvēlieties iespēju pievienot sākuma ekrānam.",
  "If shown, turn on Open as Web App, then tap Add.": "Ja redzama iespēja atvērt kā tīmekļa lietotni, ieslēdziet to un pieskarieties “Pievienot”.",
  "Open this page in Chrome and tap the ⋮ menu.": "Atveriet šo lapu pārlūkā Chrome un pieskarieties izvēlnei ⋮.",
  "Choose Install app or Add to Home Screen, then confirm.": "Izvēlieties instalēt lietotni vai pievienot to sākuma ekrānam un apstipriniet.",
  "The app needs a connection to this server to view and save your finances.": "Lai skatītu un saglabātu finanšu datus, lietotnei nepieciešams savienojums ar šo serveri.",
  "Open this site over HTTPS to install it on a phone.": "Lai instalētu lietotni tālrunī, atveriet šo vietni, izmantojot HTTPS.",
  "Sort categories": "Kārtot kategorijas",
  "Sort A–Z": "Kārtot A–Z",
  "Drag the handles to change the order.": "Velciet aiz rokturiem, lai mainītu secību.",
  "Move up": "Pārvietot uz augšu",
  "Move down": "Pārvietot uz leju",
  "Drag to reorder": "Velciet, lai mainītu secību",
  "Select a bar for details.": "Atlasiet stabiņu, lai skatītu informāciju.",
  "Chart details": "Diagrammas dati",
  "View category breakdown": "Skatīt sadalījumu pa kategorijām",
  "View transactions": "Skatīt darījumus",
  "Recent entries in this selection": "Pēdējie darījumi atlasītajā periodā",
  "Key figures": "Galvenie rādītāji",
  "Period comparison": "Periodu salīdzinājums",
  "Cash flow": "Naudas plūsma",
  "Balance history": "Atlikuma vēsture",
  "Spending calendar": "Izdevumu kalendārs",
  "Category breakdown": "Sadalījums pa kategorijām",
  "No-spend days": "Dienas bez tēriņiem",
  "Daily spending": "Dienas izdevumi",
  "Savings rate": "Uzkrājumu īpatsvars",
  "Previous:": "Iepriekš:",
  "Select a day for details.": "Atlasiet dienu, lai skatītu informāciju.",
  "Balance on this date": "Atlikums šajā datumā",
  "Customize statistics": "Pielāgot statistiku",
  "Default period": "Noklusējuma periods",
  "Cards and default period": "Kartītes un noklusējuma periods",
  "Display": "Attēlojums",
  "Finance management": "Finanšu pārvaldība",
  "Data and access": "Dati un piekļuve",
  "Search settings": "Meklēt iestatījumus",
  "No matching settings.": "Atbilstoši iestatījumi nav atrasti.",
  "All labels": "Visas atzīmes",
  "Filter by label": "Filtrēt pēc atzīmes",
  "Manage labels": "Pārvaldīt atzīmes",
  "Find, rename, or remove labels": "Meklējiet, pārdēvējiet vai noņemiet atzīmes",
  "No labels yet.": "Vēl nav atzīmju.",
  "Rename label": "Pārdēvēt atzīmi",
  "Remove label": "Noņemt atzīmi",
  "Remove label?": "Vai noņemt atzīmi?",
  "Remove {label} from all transactions and schedules?": "Vai noņemt atzīmi {label} no visiem darījumiem un plānotajiem maksājumiem?",
  "View only": "Tikai skatīšanai",
  "Can edit": "Var rediģēt",
  "Anyone with the link can view this wallet’s income and expenses.": "Ikviens, kam ir saite, var skatīt šī maka ienākumus un izdevumus.",
  "Anyone with the link can add, edit, and delete this wallet’s income and expenses.": "Ikviens, kam ir saite, var pievienot, labot un dzēst šī maka ienākumus un izdevumus.",
  "Transaction details": "Darījuma informācija",
  "No labeled transactions in this period.": "Šajā periodā nav darījumu ar atzīmēm.",
  "Show more labels": "Rādīt vairāk atzīmju",
  "Transactions with several labels appear under each one.": "Darījumi ar vairākām atzīmēm parādās pie katras no tām.",
  "Create account": "Izveidot kontu",
  "Your name": "Jūsu vārds",
  "Username": "Lietotājvārds",
  "Back to sign in": "Atpakaļ uz pierakstīšanos",
  "Use 3 to 40 letters, numbers, dots, hyphens, or underscores for your username.": "Lietotājvārdam izmantojiet 3–40 latīņu burtus, ciparus, punktus, defises vai pasvītras.",
  "Sign in or create an account to add this shared wallet.": "Pierakstieties vai izveidojiet kontu, lai pievienotu šo koplietoto maku.",
  "Shared with you": "Ar jums koplietotie",
  "My account": "Mans konts",
  "Remove from my account": "Noņemt no mana konta",
  "Remove shared wallet?": "Vai noņemt koplietoto maku?",
  "You can add it again using an active sharing link.": "Varat to atkal pievienot, izmantojot aktīvu koplietošanas saiti.",
  "Accounts": "Konti",
  "Registration and account management": "Reģistrācija un kontu pārvaldība",
  "Anyone can create an account.": "Ikviens var izveidot kontu.",
  "Other accounts are paused while this mode is off.": "Kamēr šis režīms ir izslēgts, pārējie lietotāji nevar pierakstīties.",
  "Administrator": "Administrators",
  "Deletion pending": "Dzēšana nav pabeigta",
  "Multi-account mode": "Vairāku kontu režīms",
  "Change access": "Mainīt piekļuvi",
  "Enable multi-account mode": "Ieslēgt vairāku kontu režīmu",
  "Registered accounts": "Reģistrētie konti",
  "You will sign in with this username and your current password.": "Pierakstoties izmantojiet šo lietotājvārdu un pašreizējo paroli.",
  "Turning this off pauses registration and access for other accounts. Their data is kept.": "Izslēdzot šo režīmu, reģistrācija un citu kontu piekļuve tiek apturēta. Dati tiek saglabāti.",
  "Delete account?": "Vai dzēst kontu?",
  "Delete the account {name} and all its financial data?": "Vai dzēst kontu {name} un visus tā finanšu datus?",
  "Delete account": "Dzēst kontu",
  "Sign in to add this shared wallet.": "Pierakstieties, lai pievienotu šo koplietoto maku.",
  "Choose an option": "Izvēlieties iespēju",
  "Search options": "Meklēt sarakstā",
  "No matching options.": "Nav atbilstošu iespēju.",
  "Storage location": "Datu glabāšanas vieta",
  "Path to the JSON file on this server": "Ceļš uz JSON failu šajā serverī",
  "Your session expired. The form is still open.": "Sesija ir beigusies. Ievadītie dati joprojām ir veidlapā.",
  "Data changed while this form was open. Check the latest entry before trying again.": "Dati mainījās, kamēr veidlapa bija atvērta. Pirms atkārtota mēģinājuma pārbaudiet jaunāko ierakstu.",
  "Sign in in a new tab, then return to this form.": "Pierakstieties jaunā cilnē un atgriezieties šajā veidlapā.",
  "Pull down to refresh": "Pavelciet uz leju, lai atjauninātu",
  "Release to refresh": "Atlaidiet, lai atjauninātu",
  "Refreshing…": "Atjaunina…",
  "Data refreshed.": "Dati atjaunināti.",
  "Updating the app…": "Atjaunina lietotni…",
  "Could not refresh data. Please try again.": "Neizdevās atjaunināt datus. Mēģiniet vēlreiz."
};
const translations = {ru:russian,lv:latvian}[language];
const t = (english, russianOverride) => (language === 'ru' ? russianOverride : undefined) ?? translations?.[english] ?? english;
const locale = {ru:'ru-RU',lv:'lv-LV'}[language] || 'en-GB';
const app = document.querySelector('#app');
const nav = document.querySelector('#tabbar');
const dialog = document.querySelector('#mm-dialog');
const pickerDialog = document.querySelector('#mm-picker-dialog');
let csrf = document.querySelector('meta[name=csrf]').content;
const loadedBuild = document.querySelector('meta[name=wallet-build]').content;
const scales = <?= jsonText(CURRENCIES) ?>;
const colors = ['brand','sky','orange','violet','pink','red','teal','gold'];
const colorNames = [t("Lime"),t("Blue"),t("Orange"),t("Purple"),t("Pink"),t("Red"),t("Teal"),t("Yellow")];
const typeNames = {expense:t("Expense"),income:t("Income"),transfer:t("Transfer"),both:t("Income and expenses")};
const kinds = {card:t("Card"),cash:t("Cash"),savings:t("Savings"),credit:t("Credit"),crypto:t("Crypto wallet")};
const periods = {once:t("Once"),weekly:t("Weekly"),monthly:t("Monthly"),yearly:t("Yearly"),custom:t("Custom range")};
const categoryIconChoices = Object.entries(<?= jsonText(CATEGORY_ICONS) ?>).map(([id,label])=>({id,label:t(label)}));
const aliases = {home:'house',settings:'gear',search:'magnifier',back:'chevronLeft',next:'chevronRight',close:'xmark',spark:'sparkles'};
const financeIcons = {
  globe:'<circle cx="12" cy="12" r="8.2"/><path d="M3.8 12h16.4M12 3.8c2.1 2.2 3.2 5.1 3.2 8.2s-1.1 6-3.2 8.2c-2.1-2.2-3.2-5.1-3.2-8.2s1.1-6 3.2-8.2Z"/>',
  lock:'<rect x="5.5" y="10" width="13" height="10" rx="2"/><path d="M8 10V7.5a4 4 0 0 1 8 0V10m-4 4v2"/>',
  grip:'<path d="M9 6h.01m6 0h.01M9 12h.01m6 0h.01M9 18h.01m6 0h.01" stroke-width="2.7"/>',
  wallet:'<rect x="3.5" y="6" width="17" height="13" rx="2.6"/><path d="M4.6 6 16 3.8M20.5 10.1h-5.3a2.4 2.4 0 0 0 0 4.8h5.3m-4.9-2.4h.1"/>',
  card:'<rect x="3.5" y="5.5" width="17" height="13" rx="2.4"/><path d="M3.5 9.5h17M6.5 15h4"/>',
  basket:'<path d="M3.5 10h17l-2.3 8.3a1.6 1.6 0 0 1-1.6 1.2H7.4a1.6 1.6 0 0 1-1.6-1.2L3.5 10Zm4-1L10 4.5M16.5 9 14 4.5m-4.5 8v3.8m5-3.8v3.8"/>',
  bag:'<path d="M5 8h14l1.2 11.6H3.8L5 8Zm4 1V6a3 3 0 0 1 6 0v3"/>',
  cup:'<path d="M4.5 6.5h12v5.3A5.2 5.2 0 0 1 11.3 17H9.7a5.2 5.2 0 0 1-5.2-5.2V6.5Zm12 1h2a2 2 0 0 1 0 4h-2M3.5 20h15"/>',
  car:'<path d="M4 10l2-5h12l2 5v6.8H4V10Zm0 0h16M6 17v2m12-2v2M7 13h2m6 0h2"/>',
  tag:'<path d="M4 4.5h7.4l8.4 8.4a1.4 1.4 0 0 1 0 2l-5 5a1.4 1.4 0 0 1-2 0L4 11V4.5Z"/><circle cx="8.3" cy="8.6" r="1"/>',
  leaf:'<path d="M5 19C3 9 8 5 19.5 4.5 20 15.5 15 21 5 19Zm0 0 9-9"/>',
  plane:'<path d="M3.5 10.5 11 12l6.5-6.5c2-2 4-.5 2 1.8l-6.6 6.6 1.5 7-2-.5-2.8-5.1-3 1-.7 2-1.4-.3-.8-3.5L2 12.5Z"/>',
  eye:'<path d="M3 12s3.2-5.4 9-5.4 9 5.4 9 5.4-3.2 5.4-9 5.4S3 12 3 12Z"/><circle cx="12" cy="12" r="2.2"/>',
  hidden:'<path d="M3.5 4 20.5 20M6 7.5C4 9 3 12 3 12s3.2 5.4 9 5.4c1.4 0 2.6-.3 3.7-.8M10 6.8a9 9 0 0 1 2-.2c5.8 0 9 5.4 9 5.4a12 12 0 0 1-1.8 2.5"/>',
  cash:'<rect x="3.5" y="6" width="17" height="12" rx="2.4"/><circle cx="12" cy="12" r="2.7"/><path d="M6.5 12h.2m10.6 0h.2"/>',
  coin:'<circle cx="12" cy="12" r="8"/><path d="M14.4 8.6h-3a1.7 1.7 0 0 0 0 3.4h1.2a1.7 1.7 0 0 1 0 3.4h-3M12 7v1.6m0 6.8V17"/>',
  savings:'<path d="M8 4h8m-7 0v3a5 5 0 0 0-3 4.5V18a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2v-6.5A5 5 0 0 0 15 7V4M6.2 13h11.6m-7 3.5h2.4"/>',
  receipt:'<path d="M6 4.5h12v15l-2-1.4-2 1.4-2-1.4-2 1.4-2-1.4-2 1.4zm3.3 4.6h5.4m-5.4 3.7h5.4"/>',
  incoming:'<path d="M17.5 6.5 6.5 17.5m0-7.5v7.5H14"/>',
  outgoing:'<path d="m6.5 17.5 11-11m-7.5 0h7.5V14"/>',
  bolt:'<path d="m13.5 3-8 10h5.3l-.3 8 8-10h-5.3z"/>',
  droplet:'<path d="M12 3.2c3.5 4 6.3 7 6.3 10.2a6.3 6.3 0 0 1-12.6 0c0-3.2 2.8-6.2 6.3-10.2Z"/><path d="M9 14.4a3 3 0 0 0 2.7 2.7"/>',
  phone:'<rect x="6.5" y="3.5" width="11" height="17" rx="2.4"/><path d="M10.5 6.3h3m-1.6 11.4h.2"/>',
  subscription:'<rect x="3.5" y="5.8" width="17" height="12.4" rx="2.7"/><path d="m10.5 9.2 4.5 2.8-4.5 2.8z"/>',
  cutlery:'<path d="M5 4v5a2.5 2.5 0 0 0 5 0V4M7.5 4v16m10 0V4c-2.1 1-3.5 3.8-3.5 7v2h3.5"/>',
  wrench:'<path d="M20 6.8a4.6 4.6 0 0 1-5.7 5.7l-6.7 6.7a2 2 0 0 1-2.8-2.8l6.7-6.7a4.6 4.6 0 0 1 5.7-5.7l-2.6 2.6 2.8 2.8z"/>',
  paw:'<path d="M12 12.5c2.2 0 5.9 3.1 5.9 5.2 0 1.5-1.3 2.3-2.6 1.9-1.3-.4-2.1-1-3.3-1s-2 .6-3.3 1c-1.3.4-2.6-.4-2.6-1.9 0-2.1 3.7-5.2 5.9-5.2Z"/><circle cx="5.4" cy="10.8" r="1.5"/><circle cx="9.5" cy="6.8" r="1.7"/><circle cx="14.5" cy="6.8" r="1.7"/><circle cx="18.6" cy="10.8" r="1.5"/>',
  family:'<circle cx="9" cy="7.8" r="3"/><circle cx="17.4" cy="10.4" r="2.2"/><path d="M3.3 19v-1.6a4.2 4.2 0 0 1 4.2-4.2h3a4.2 4.2 0 0 1 4.2 4.2V19m1.9-4.2h1.2a3.1 3.1 0 0 1 3.1 3.1V19"/>',
  book:'<path d="M12 6.4C10 4.8 7 4.5 3.5 5.4v13c3.5-.9 6.5-.6 8.5 1 2-1.6 5-1.9 8.5-1v-13c-3.5-.9-6.5-.6-8.5 1Zm0 0v13"/>',
  pill:'<rect x="4" y="8" width="16" height="8" rx="4" transform="rotate(-45 12 12)"/><path d="m9.2 9.2 5.6 5.6"/>',
  dumbbell:'<path d="M8.2 12h7.6M3.5 10v4m17-4v4M5.5 8h2.7v8H5.5zm10.3 0h2.7v8h-2.7z"/>',
  shirt:'<path d="m8.6 4.2-5 2.7 1.7 4.5 2.3-.8v9h8.8v-9l2.3.8 1.7-4.5-5-2.7c-.7 2.6-6.1 2.6-6.8 0Z"/>',
  briefcase:'<rect x="3.4" y="8" width="17.2" height="11" rx="2.2"/><path d="M9 8V5.8h6V8M3.4 12.1h17.2m-8.6-1.1v2.2"/>',
  train:'<rect x="5.6" y="3.8" width="12.8" height="14.5" rx="3.4"/><path d="M5.6 11.8h12.8M12 4v7.8m-4.2 6.4-1.6 2m10-2 1.6 2M9.3 15.1h.1m5.2 0h.1"/>',
  fuel:'<path d="M4 20h10M5.5 20V5.4A1.4 1.4 0 0 1 6.9 4h4.2a1.4 1.4 0 0 1 1.4 1.4V20m-7-10.5h7m0 3h1.9a1.7 1.7 0 0 1 1.7 1.7v2.2a1.8 1.8 0 0 0 3.6 0V9.2l-3.1-3m3.1 4.4h-1.5l-1.5-1.5"/>',
  bike:'<circle cx="5.7" cy="16" r="3.3"/><circle cx="18.3" cy="16" r="3.3"/><path d="m5.7 16 3.5-6.1 3.2 6.1h-6.7m6.7 0 3-6.2m2.9 6.2-3.5-8h2.5m-9.5 0h2.3"/>',
  devices:'<path d="M12.4 15.5H5.2a1.6 1.6 0 0 1-1.6-1.6V6.2a1.6 1.6 0 0 1 1.6-1.6h12.2a1.6 1.6 0 0 1 1.6 1.6v1.4m-8.4 8v3.8m-3 0h4.6"/><rect x="14" y="9" width="6.8" height="10.7" rx="1.5"/><path d="M17.3 17.4h.2"/>',
};
const walletGlyph={card:'card',cash:'cash',savings:'savings',credit:'card',crypto:'coin'};
const entryTypes = {
  expense:{icon:'outgoing',color:'orange'},
  income:{icon:'incoming',color:'brand'},
  transfer:{icon:'swap',color:'sky'},
};
const esc = value => String(value ?? '').replace(/[&<>"']/g, char => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'})[char]);
const icon = (name, extra='') => `<svg class="icn ${extra}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="var(--icon-stroke)" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">${financeIcons[name] || upstreamIcons[aliases[name] || name] || upstreamIcons.list}</svg>`;
const obj = value => Object.entries(value || {});
const choices = value => Object.entries(value).map(([id,label]) => ({id,label}));
const currencyChoices = Object.keys(scales).map(id => ({id,label:id}));
const accentChoices = colors.map((id,i)=>({id,label:colorNames[i]}));
const colorChoices = accentChoices.map(item=>item.id==='brand'?{...item,label:t('App accent')}:item);
const formatMajor = (number, code) => new Intl.NumberFormat(locale, {style:'currency',currency:code, maximumFractionDigits:scales[code],minimumFractionDigits:Math.min(scales[code],2)}).format(number);
const decimal = (n, code) => (Number(n || 0) / 10 ** scales[code]).toFixed(scales[code]);
let session = {role:'login'};
let S = {};
let today = '';
let currentRoute = '';
let weekOffset = 0;
let day = '';
let statRange = 'month';
let statType = 'expense';
let labelReportType = 'expense';
let statsWallet='';
let statsFrom='';
let statsTo='';
let walletFilter = '';
let txType = '';
let q = '';
let catFilter = '';
let labelFilter = '';
let txFrom = '';
let txTo = '';
let selectionMode = false;
let selected = new Set();
let transientHidden;
let toastTimer;
let submitter;
let requestBusy = false;
const standaloneMode=matchMedia('(display-mode: standalone)');
let installPrompt;
let installedHere=false;

function syncInstallButtons() {
  const installed=installedHere||standaloneMode.matches||navigator.standalone===true;
  document.querySelectorAll('[data-act=installApp], .app-install-banner').forEach(element=>element.hidden=installed);
}
window.addEventListener('beforeinstallprompt',event=>{
  event.preventDefault();
  installPrompt=event;
});
window.addEventListener('appinstalled',()=>{
  installPrompt=undefined;
  installedHere=true;
  syncInstallButtons();
});
standaloneMode.addEventListener('change',syncInstallButtons);

function installHelp() {
  const apple=/iPhone|iPad|iPod/i.test(navigator.userAgent) || (navigator.platform==='MacIntel'&&navigator.maxTouchPoints>1);
  const android=/Android/i.test(navigator.userAgent);
  const steps=(title,items)=>`<section class="mm-install-steps"><h4>${title}</h4>
    <ol>${items.map(item=>`<li>${esc(item)}</li>`).join('')}</ol></section>`;
  const iphone=steps('iPhone / iPad',[
    t('Open this page in Safari and tap Share.'),
    t('Choose Add to Home Screen.'),
    t('If shown, turn on Open as Web App, then tap Add.'),
  ]);
  const chrome=steps('Android',[
    t('Open this page in Chrome and tap the ⋮ menu.'),
    t('Choose Install app or Add to Home Screen, then confirm.'),
  ]);
  showDialog(t('Install app'),`<div class="mm-install">
    <div class="mm-actions"><img class="mm-install-icon" src="?app-icon=180&amp;v=<?= APP_ICON_VERSION ?>" width="48" height="48" alt=""><strong>${t('Add Money Manager to your home screen')}</strong></div>
    ${apple?iphone:android?chrome:iphone+chrome}
    ${window.isSecureContext?'':`<p class="mm-hint">${t('Open this site over HTTPS to install it on a phone.')}</p>`}
    <p class="mm-hint">${t('The app needs a connection to this server to view and save your finances.')}</p>
  </div>`);
}
async function installApp() {
  const prompt=installPrompt;
  if (!prompt) {
    installHelp();
    return;
  }
  installPrompt=undefined;
  try {
    const result=await prompt.prompt();
    const choice=result?.outcome?result:await prompt.userChoice;
    if (choice?.outcome==='accepted') {
      installedHere=true;
      syncInstallButtons();
    }
  } catch {
    installHelp();
  }
}

function theme() {
  walletAppearance.apply(S.settings, session.role === 'owner');
}
walletAppearance.systemTheme.addEventListener('change',()=>{theme();paintBalanceTrends();});
const owner = () => session.role === 'owner';
const canEdit = () => owner() || session.canEdit === true;
const rowList = key => obj(S[key]);
const wallets = (archived=false) => rowList('wallets').filter(([,w])=>archived || !w.archived);
const walletChoice = ([id,w]) => ({id,label:`${w.name} · ${w.currency}`,icon:walletGlyph[w.kind],color:w.color});
const walletChoices = (archived=false) => wallets(archived).map(walletChoice);
const categoryName = category => category?.displayName || category?.name || t('Other');
const catChoices = (type='') => rowList('categories').filter(([,c])=>!type || [type,'both'].includes(c.type))
  .map(([id,c])=>({id,label:categoryName(c),icon:c.icon,color:c.color}));
const hidden = () => transientHidden ?? S.settings?.hidden;
const money = (minor,code) => hidden() ? '••••' : formatMajor(minor / 10 ** scales[code], code);
const valueText = (value, code) => value === null ? '—' : money(value,code);
const convert = (minor, from, to) => {
  if (from === to) return minor;
  const rates=S.settings.rates;
  if (!rates[from] || !rates[to]) return minor === 0 ? 0 : null;
  return Math.round(minor / 10 ** scales[from] * rates[to] / rates[from] * 10 ** scales[to]);
};
const dateObj = d => new Date(d + 'T12:00:00Z');
const iso = d => d.toISOString().slice(0,10);
function shift(date,days) {
  const d=dateObj(date);
  d.setUTCDate(d.getUTCDate()+days);
  return iso(d);
}
const monthStart = date => date.slice(0,7) + '-01';
function monthShift(date, count) {
  const d=dateObj(monthStart(date));
  d.setUTCMonth(d.getUTCMonth()+count);
  return iso(d);
}
const monday = date => shift(date,-((dateObj(date).getUTCDay()+6)%7));
const human = (date, opts={day:'numeric', month:'long'}) => new Intl.DateTimeFormat(locale,{...opts,timeZone:'UTC'}).format(dateObj(date));
const txs = () => rowList('transactions').reverse().sort(([,x],[,y])=>y.date.localeCompare(x.date));
const matches = (selection,...values) => Array.isArray(selection)
  ? selection.length===0 || values.some(v=>selection.includes(v)) : !selection || values.includes(selection);
const timebox = (from,to,type='',wallet='',category='',label='') => txs().filter(([,t]) => t.date >= from && t.date <= to &&
  (!type || t.type===type) && matches(wallet,t.wallet,t.to) && matches(category,t.category) && (!label || t.labels.includes(label)));
function summed(rows, c) {
  let n=0, missing=false;
  for (const [,t] of rows) {
    const value=convert(t.amount,S.wallets[t.wallet].currency,c);
    missing ||= value === null;
    n += value ?? 0;
  }
  return missing ? null : n;
}
function balance(id) {
  const w=S.wallets[id];
  let total=w.opening;
  for (const [,t] of txs()) {
    if (t.date > today) continue;
    if (t.wallet===id) total += t.type==='income' ? t.amount : -t.amount;
    if (t.type==='transfer' && t.to===id) total += t.target;
  }
  return total;
}
const currentWorkspace=()=>new URLSearchParams(location.search).get('workspace')||'';
function apiUrl(path,fields={}) {
  const search=new URLSearchParams({api:path,...fields});
  const workspace=currentWorkspace();
  if (workspace) search.set('workspace',workspace);
  return '?'+search;
}
function workspaceUrl(id) {
  const url=new URL(location.href);
  if (id) url.searchParams.set('workspace',id);
  else url.searchParams.delete('workspace');
  url.hash=id?'':'wallets';
  return url.href;
}
const call = async (path, body) => {
  const response = await fetch(apiUrl(path), body===undefined ? {cache:'no-store'} : {
    method:'POST', headers:{'Content-Type':'application/json','X-CSRF-Token':csrf},
    body:JSON.stringify({...body,...(session.account?{accountKey:session.account.username}:{})})
  });
  let result;
  try { result = await response.json(); }
  catch { throw new Error(t("The server returned an incomplete response (HTTP ") + response.status + ').'); }
  if (!response.ok) throw Object.assign(new Error(result.error || t("The request failed.")),{code:result.code});
  if (path==='state') {
    const refreshed=response.headers.get('X-MM-CSRF');
    if (/^[a-f0-9]{48}$/.test(refreshed)) csrf=refreshed;
    result.appBuild=response.headers.get('X-MM-Build');
  }
  return result;
};
function canRetryNewTransaction(payload,before,after) {
  if (payload.action!=='transaction'||payload.id) return false;
  for (const id of payload.type==='transfer'?[payload.wallet,payload.to]:[payload.wallet]) {
    const old=before.wallets?.[id], current=after.wallets?.[id];
    if (!old||!current||current.archived||old.currency!==current.currency) return false;
  }
  if (payload.type==='transfer') return true;
  const old=before.categories?.[payload.category], current=after.categories?.[payload.category];
  return !!old && !!current && old.type===current.type;
}
async function saveChange(payload) {
  const original=session;
  const before=S;
  const retried=new Set();
  for (;;) {
    try { return await call('mutate',payload); }
    catch (error) {
      if (!['csrf_stale','version_conflict'].includes(error.code)||retried.has(error.code)) throw error;
      retried.add(error.code);
      const latest=await call('state');
      if (latest.role!==original.role || (latest.scope||'')!==(original.scope||'')
        || latest.account?.username!==original.account?.username || latest.workspace!==original.workspace) {
        if (payload.action==='logout' && latest.role==='login') return latest;
        throw Object.assign(new Error(t('Your session expired. The form is still open.')),{code:'auth_required'});
      }
      if (error.code==='version_conflict') {
        if (!canRetryNewTransaction(payload,before,latest.data)) {
          throw new Error(t('Data changed while this form was open. Check the latest entry before trying again.'));
        }
        payload={...payload,version:latest.data.version};
      }
    }
  }
}
function accept(response) {
  const isNewSession=!S.settings || session.role!==response.role || session.scope!==response.scope
    || session.account?.username!==response.account?.username;
  if (isNewSession && S.settings) {
    resetFilters();
    statsWallet=statsFrom=statsTo='';
    transientHidden=undefined;
  }
  session=response;
  S=response.data || {};
  if (isNewSession && S.settings) statRange=S.settings.reportPeriod || 'month';
  today=response.today || today;
  document.title=appName();
  theme();
}
const appName = () => S.settings?.appName || 'MyWorld Money';
const languageOptions=[['en','English'],['ru','Русский'],['lv','Latviešu']];
const languageName=()=>languageOptions.find(([code])=>code===language)?.[1]||'English';
function languageUrl(code) {
  const url=new URL(location.href);
  url.searchParams.set('lang',code);
  return url.href;
}
function loginLanguageMenu() {
  const links=languageOptions.map(([code,label])=>`<a href="${esc(languageUrl(code))}" lang="${code}" ${code===language?'aria-current="true"':''}>${label}</a>`).join('');
  return `<div class="login-language"><button type="button" class="login-language-trigger" aria-expanded="false" aria-controls="login-language-options" aria-label="${esc(t('Language'))} (${language.toUpperCase()})">${icon('globe')}<span>${language.toUpperCase()}</span></button><nav id="login-language-options" class="login-language-options" aria-label="${esc(t('Language'))}" hidden>${links}</nav></div>`;
}
function languageSettings() {
  showDialog(t('Language'),block(languageOptions.map(([code,label])=>row('globe','sky',label,'','changeLanguage',code,
    code===language?icon('checkCircle','lrow-k'):'<span></span>','',code===language))));
}
function changeLanguage(code) {
  if (!languageOptions.some(([id])=>id===code)) return;
  dialog.close();
  if (code!==language) location.assign(languageUrl(code));
}
const sourceLink = () => `<footer class="mm-source"><div>© 2026 Renat K. (renat2985) · <a href="https://github.com/renat2985/money-manager" target="_blank" rel="noopener noreferrer">Money Manager · GitHub</a></div><a href="?source=1">${t("Source code · AGPL‑3.0")}</a></footer>`;
const pageHead = (title,subtitle='',actions='') => {
  if (S.settings && !route().includes('/')) actions+=iconButton('lock',t('Sign out'),'quickLogout');
  return `<header class="hdr"><div><h1>${esc(title)}</h1>${subtitle ? `<p class="sub">${esc(subtitle)}</p>` : ''}</div>${actions? `<div class="hdr-actions">${actions}</div>`:''}</header>`;
};
const iconButton = (glyph,label,action,id='') => `<button type="button" class="iconbtn" data-act="${action}" data-id="${esc(id)}" aria-label="${esc(label)}">${icon(glyph)}</button>`;
const btn = (label, action, id='', style='tinted sm', disabled=false) => `<button type="button" class="btn ${style}" data-act="${action}" data-id="${esc(id)}"${disabled?' disabled':''}>${esc(label)}</button>`;
const section = (title,action='') => `<div class="mm-section mm-between"><h2>${esc(title)}</h2>${action}</div>`;
const tile = (glyph,color='') => `<span class="mm-tile" ${color?`data-color="${esc(color)}"`:''}>${icon(glyph)}</span>`;
const mini = (glyph,color='') => `<span class="mm-mini" data-color="${esc(color)}" aria-hidden="true">${icon(glyph)}</span>`;
const walletArt = (glyph='wallet',color='brand',small=false) => `<span class="mm-wallet-art${small?' small':''}" data-color="${esc(color)}" aria-hidden="true">${mini(glyph)}${mini(glyph==='coin'?'coin':'card')}${icon('spark')}</span>`;
const empty = text => `<div class="mm-block mm-empty">${esc(text)}</div>`;
function row(glyph,color,title,subtitle,action='',id='',end='',illustration='',pressed=null) {
  const html = `${illustration || tile(glyph,color)}<span class="mm-grow"><span>${esc(title)}</span>${subtitle?`<span class="mm-meta">${esc(subtitle)}</span>`:''}</span>${end || (action?icon('next','mm-chev'):'')}`;
  if (!action) return `<div class="mm-row">${html}</div>`;
  return `<button type="button" class="mm-row" data-act="${action}" data-id="${esc(id)}"${pressed===null?'':` aria-pressed="${pressed}"`}>${html}</button>`;
}
const block = rows => `<div class="mm-block">${rows.join('')}</div>`;
const pill = (color,value) => `<span class="mm-amount ${color}">${esc(value)}</span>`;
const currentWallet = id => S.wallets[id]?.name || t("Wallet");
const nameOf = entry => entry.name || (entry.category ? categoryName(S.categories[entry.category]) : typeNames[entry.type]);
const labelText = label => label.startsWith('#')?label:'#'+label;
function labelChips(labels) {
  if (!labels?.length) return '';
  return `<div class="mm-label-chips" aria-label="${t('Labels')}">${labels.map(label=>
    `<button type="button" class="mm-label-chip" data-act="labelHistory" data-id="${esc(label)}" aria-label="${esc(t('Filter by label')+' '+labelText(label))}">${esc(labelText(label))}</button>`).join('')}</div>`;
}
function txRow([id,entry], {compact=false,select=false,showDate=false}={}) {
  const c=S.categories[entry.category];
  const sign=entry.type==='income'?'+':entry.type==='expense'?'−':'';
  const sub = (showDate?chartDateRange(entry.date,entry.date)+' · ':'')
    + (compact||!c ? currentWallet(entry.wallet) : [currentWallet(entry.wallet),categoryName(c)].join(' · '))
    + (entry.type==='transfer' ? ' → ' + currentWallet(entry.to) : '');
  const checked=select?selected.has(id):null;
  const main=row(entry.type==='transfer'?'swap':c?.icon || 'tag',c?.color || 'sky',nameOf(entry),sub,select?'selectTx':'tx',id,
    select?`<span class="mm-select-circle" aria-hidden="true">${checked?icon('checkCircle'):''}</span>`:pill(entry.type==='income'?'mm-income':'',sign+money(entry.amount,S.wallets[entry.wallet].currency)),
    entry.hasReceipt?`<span class="mm-row-art">${tile(c?.icon||'tag',c?.color||'sky')}${icon('receipt','mm-row-receipt')}</span>`:'',checked);
  return `<div class="mm-tx-item">${main}${select?'':labelChips(entry.labels)}</div>`;
}
function seg(items, on, action) {
  const index=Math.max(0,items.findIndex(i=>i[0]===on));
  return `<div class="seg" style="--n:${items.length};--i:${index}"><span class="seg-sel" aria-hidden="true"></span>${items.map(([id,label])=>`<button type="button" class="${id===on?'on':''}" aria-pressed="${id===on}" data-act="${action}" data-id="${esc(id)}">${esc(label)}</button>`).join('')}</div>`;
}
function pickerIcon(name,item) {
  if (!item) return '';
  if (name==='icon') return mini(item.id,'brand');
  if (['accent','color'].includes(name)) return `<span class="mm-picker-swatch${name==='accent'?' mm-accent-swatch':''}" data-color="${esc(item.id)}" aria-hidden="true"></span>`;
  if (item.icon) return mini(item.icon,item.color);
  if (name==='kind') return mini(walletGlyph[item.id]||'wallet','brand');
  if (name==='theme') return mini(item.id==='light'?'sun':item.id==='dark'?'moon':'settings','sky');
  if (name==='type') return mini(entryTypes[item.id]?.icon||'swap',entryTypes[item.id]?.color||'sky');
  return '';
}
function pickerSummary(name,items,values) {
  const selected=items.filter(item=>values.includes(item.id));
  return pickerIcon(name,selected.length===1?selected[0]:null)
    + `<span class="mm-picker-value">${esc(selected.map(item=>item.label).join(', ')||t('All'))}</span>`
    + icon('chevronDown','mm-picker-chevron');
}
function choose(name,items,value,attrs='',title='') {
  const picked=items.some(item=>item.id===value)?value:(items[0]?.id||'');
  return `<span class="mm-picker" data-picker-name="${name}" data-picker-title="${esc(title)}" data-picker-options="${esc(JSON.stringify(items))}">
    <input type="hidden" name="${name}" value="${esc(picked)}" ${attrs}>
    <button class="field mm-picker-trigger" type="button" aria-haspopup="dialog" ${title?`aria-label="${esc(title)}"`:''} ${items.length?'':'disabled'}>${pickerSummary(name,items,[picked])}</button></span>`;
}
const pickerOptions = wrapper => JSON.parse(wrapper.dataset.pickerOptions);
function pickerTitle(trigger) {
  const wrapper=trigger.closest('.mm-picker');
  return wrapper.dataset.pickerTitle || wrapper.closest('.mm-field-group')?.querySelector(':scope > span')?.textContent || t('Choose an option');
}
function labelPicker(trigger) {
  const selection=trigger.querySelector('.mm-picker-value').textContent;
  trigger.setAttribute('aria-label',pickerTitle(trigger)+': '+selection);
}
const labelPickers = root => root.querySelectorAll('.mm-picker-trigger').forEach(labelPicker);
function updatePicker(field,items,value=field.value) {
  const wrapper=field.closest('.mm-picker');
  const trigger=wrapper.querySelector('button');
  wrapper.dataset.pickerOptions=JSON.stringify(items);
  field.value=items.some(item=>item.id===value)?value:(items[0]?.id||'');
  trigger.innerHTML=pickerSummary(field.name,items,[field.value]);
  trigger.disabled=field.disabled||!items.length;
  labelPicker(trigger);
}
let activePicker;
function openPicker(trigger) {
  if (pickerDialog.open) return;
  const wrapper=trigger.closest('.mm-picker');
  const name=wrapper.dataset.pickerName;
  const title=pickerTitle(trigger);
  const items=pickerOptions(wrapper);
  const multiple=wrapper.hasAttribute('data-multiple');
  const values=new Set(Array.from(wrapper.querySelectorAll('input'),input=>input.value));
  activePicker={trigger,wrapper,name,items,multiple,values};
  const search=items.length>8||['category','categories','label'].includes(name);
  pickerDialog.innerHTML=`<div class="mm-sheet-handle" aria-hidden="true"><div class="grab"></div></div>
    <div class="mm-sheet-head"><h3 id="mm-picker-title" tabindex="-1" autofocus>${esc(title)}</h3><button class="iconbtn" data-picker-close aria-label="${t('Close')}">${icon('close')}</button></div>
    ${search?`<div class="picker-search kb-lift"><input class="field" type="search" data-picker-search aria-label="${t('Search options')}" placeholder="${t('Search options')}"></div>`:''}
    <div class="sect-b" data-picker-rows></div>
    ${multiple?`<div class="mm-picker-footer"><button type="button" class="btn primary" data-picker-done>${t('Done')}</button></div>`:''}`;
  renderPickerRows();
  pickerDialog.showModal();
  pickerDialog.querySelector("#mm-picker-title").focus({preventScroll:true});
  pickerDialog.scrollTop=0;
  updateKeyboardInset();
}
function renderPickerRows() {
  const {name,items,values}=activePicker;
  const search=pickerDialog.querySelector('[data-picker-search]')?.value.trim().toLocaleLowerCase(locale)||'';
  const rows=items.map((item,index)=>({item,index})).filter(({item})=>item.label.toLocaleLowerCase(locale).includes(search));
  pickerDialog.querySelector('[data-picker-rows]').innerHTML=rows.length?rows.map(({item,index})=>
    `<button type="button" class="lrow tap mm-picker-option" data-picker-index="${index}" aria-pressed="${values.has(item.id)}">${pickerIcon(name,item)}<span class="lrow-m"><span class="lrow-t">${esc(item.label)}</span></span>${values.has(item.id)?icon('checkCircle','lrow-k'):''}</button>`
  ).join(''):`<div class="mm-empty">${t('No matching options.')}</div>`;
}
function applyPicker(values) {
  const {wrapper,name,items,trigger,multiple}=activePicker;
  if (multiple) {
    wrapper.querySelectorAll('input').forEach(input=>input.remove());
    for (const value of values) {
      const input=document.createElement('input');
      Object.assign(input,{type:'hidden',name,value});
      wrapper.prepend(input);
    }
    trigger.innerHTML=pickerSummary(name,items,values);
    labelPicker(trigger);
    updateBudget(trigger.form);
    pickerDialog.close();
  } else {
    const field=wrapper.querySelector('input');
    updatePicker(field,items,values[0]);
    pickerDialog.close();
    field.dispatchEvent(new Event('change',{bubbles:true}));
  }
}
function spendingBars(from,to,currency,type='expense',wallet='') {
  const buckets=[];
  const entries=timebox(from,to,type,wallet);
  const length=Math.round((dateObj(to)-dateObj(from))/86400000)+1;
  const size=Math.max(1,Math.ceil(length/12));
  for (let i=0;i<length;i+=size) {
    const start=shift(from,i);
    const end=shift(from,Math.min(length-1,i+size-1));
    const rows=entries.filter(([,entry])=>entry.date>=start&&entry.date<=end);
    buckets.push({start,end,total:summed(rows,currency)});
  }
  const max=Math.max(1,...buckets.map(b=>b.total??0));
  const label=type==='expense'?t('Expense chart'):t('Income chart');
  return `<figure data-time-chart data-chart-type="${type}" data-chart-wallet="${esc(wallet)}" data-chart-currency="${currency}">
    <figcaption class="mm-chart-preview mm-hint" data-chart-preview>${t('Select a bar for details.')}</figcaption>
    <div class="mm-bars" role="group" aria-label="${label}">${buckets.map(({start,end,total})=>{
      const description=chartDateRange(start,end)+' · '+valueText(total,currency);
      return `<button type="button" class="mm-chart-bar" data-act="chartBucket" data-start="${start}" data-end="${end}" aria-label="${esc(description)}" aria-pressed="false">
        <i style="height:${Math.max(2,100*(total??0)/max)}%"></i></button>`;
    }).join('')}</div>
    <div class="mm-plot-caption mm-hint"><span>${human(from)}</span><span>${human(to)}</span></div></figure>`;
}
function chartDateRange(start,end) {
  const showYear=start.slice(0,4)!==end.slice(0,4) || start.slice(0,4)!==today.slice(0,4);
  const opts={day:'numeric',month:'short',...(showYear?{year:'numeric'}:{})};
  return start===end?human(start,opts):human(start,opts)+' – '+human(end,opts);
}
function previewBar(bar,selected=false) {
  const chart=bar.closest('[data-time-chart]');
  chart.querySelector('[data-chart-preview]').textContent=bar.getAttribute('aria-label');
  if (!selected) return;
  chart.querySelector('[aria-pressed=true]')?.setAttribute('aria-pressed','false');
  bar.setAttribute('aria-pressed','true');
}
function categoryMetrics(rows,currency) {
  const grouped=new Map();
  for (const [id,entry] of rows) {
    if (!grouped.has(entry.category)) grouped.set(entry.category,[]);
    grouped.get(entry.category).push([id,entry]);
  }
  return [...grouped].map(([id,entries])=>({id,total:summed(entries,currency),c:S.categories[id]}))
    .sort((a,b)=>(b.total??0)-(a.total??0));
}
const chartHues={brand:'var(--acc)',sky:'var(--blue)',orange:'var(--orange)',violet:'var(--purple)',pink:'var(--pink)',red:'var(--red)',teal:'var(--teal)',gold:'var(--yellow)'};
function categoryChart(metrics,total,start,end,currency) {
  if (!metrics.length) return `<p class="mm-hint">${t('No transactions in this period.')}</p>`;
  let position=0;
  const showAmounts=!!total&&!hidden();
  const segments=showAmounts?metrics.filter(m=>m.total>0).map(m=>{
    const from=position;
    position+=m.total/total*100;
    return {id:m.id,from,to:position,color:chartHues[m.c?.color]||chartHues.sky};
  }):[];
  const gradient=segments.length?`conic-gradient(${segments.map(s=>`${s.color} ${s.from}% ${s.to}%`).join(',')})`:'var(--surface-3)';
  return `<div class="mm-stats" data-category-chart data-start="${start}" data-end="${end}" data-chart-type="${statType}"
    data-chart-wallet="${esc(statsWallet)}" data-chart-currency="${currency}">
    <button type="button" class="mm-donut" data-act="chartRing" data-segments="${esc(JSON.stringify(segments))}" style="background:${gradient}" aria-label="${t('View category breakdown')}">
      <span class="mm-donut-core"><small>${hidden()?'••••':total===null?'—':'100%'}</small></span></button>
    <div class="mm-grow">${metrics.slice(0,5).map(m=>`<button type="button" class="mm-stat-line" data-act="chartCategory" data-id="${esc(m.id)}">
      <i class="mm-stat-dot" style="background:${chartHues[m.c?.color]||chartHues.sky}"></i><span class="mm-grow">${esc(categoryName(m.c))}</span>
      <strong>${hidden()?'••••':total&&m.total!==null?Math.round(m.total/total*100)+'%':'—'}</strong></button>`).join('')}</div></div>`;
}
const readChart = root => ({
  start:root.dataset.start,end:root.dataset.end,type:root.dataset.chartType,
  wallet:root.dataset.chartWallet,currency:root.dataset.chartCurrency,
});
let chartSelection;
function openChartDetails(context,category='') {
  const {start,end,type,wallet,currency,label=''}=context;
  chartSelection={...context,category};
  const rows=timebox(start,end,type,wallet,category,label);
  const title=category?categoryName(S.categories[category]):label?labelText(label):t('Chart details');
  const metrics=category?[]:categoryMetrics(rows,currency);
  const recent=rows.slice(0,8).map(entry=>txRow(entry,{compact:true,showDate:true}));
  showDialog(title,`<div class="mm-chart-details">
    <section class="card">
      <div class="mm-card-head"><div class="mm-actions">${tile(type==='income'?'incoming':'outgoing',type==='income'?'brand':'orange')}<div><span class="mm-hint">${esc(chartDateRange(start,end))}</span><h2>${esc(type==='income'?t('Income','Доходы'):t('Expenses'))}</h2></div></div></div>
      <div class="mm-value">${valueText(summed(rows,currency),currency)}</div>
      <p class="mm-hint">${t('Transactions')}: ${rows.length}${wallet?' · '+esc(currentWallet(wallet)):''}</p>
    </section>
    ${metrics.length>1?section(t('By category'))+block(metrics.map(m=>row(m.c?.icon||'tag',m.c?.color,categoryName(m.c),'','chartDrill',m.id,pill('',valueText(m.total,currency))))):''}
    ${recent.length?section(t('Recent entries in this selection'))+block(recent)+btn(t('View transactions'),'chartHistory','','tinted'):empty(t('No transactions in this period.'))}
    </div>`);
}
function homePage() {
  const start=shift(monday(today),weekOffset*7);
  const end=shift(start,6);
  if (!day) day=today;
  const period=weekOffset===0?t("This week"):`${human(start)} – ${human(end)}`;
  const c=S.settings.base;
  const dates=Array.from({length:7},(_,i)=>shift(start,i));
  const weekRows=new Map(dates.map(date=>[date,[]]));
  for (const item of timebox(start,end)) weekRows.get(item[1].date).push(item);
  const spendingFor=rows=>summed(rows.filter(([,entry])=>entry.type==='expense'),c);
  const dailySpending=dates.map(date=>spendingFor(weekRows.get(date)));
  const peak=!hidden() && dailySpending.every(Number.isFinite) ? Math.max(...dailySpending) : 0;
  const days=[t("Mon"),t("Tue"),t("Wed"),t("Thu"),t("Fri"),t("Sat"),t("Sun")].map((label,i)=>{
    const date=dates[i];
    const has=weekRows.get(date).length>0;
    const opacity=peak ? (0.3+0.7*dailySpending[i]/peak).toFixed(2) : '1';
    return `<button type="button" class="wday ${date===today?'today':''} ${day===date?'on':''}" data-act="day" data-id="${date}" aria-pressed="${day===date}"><div class="lbl">${label}</div><div class="num">${Number(date.slice(8))}</div><div class="dot ${has?'done':''}" style="opacity:${opacity}" aria-hidden="true"></div></button>`;
  }).join('');
  const have=wallets().length>0;
  const dayRows=weekRows.get(day) || timebox(day,day);
  const preview=[];
  for (const [,entry] of dayRows) {
    const category=S.categories[entry.category];
    const glyph=entry.type==='transfer'?'swap':category?.icon||'tag';
    const color=category?.color||'sky';
    if (!preview.some(item=>item.glyph===glyph && item.color===color)) preview.push({glyph,color});
    if (preview.length===2) break;
  }
  if (!preview.length) preview.push({glyph:have?'receipt':'card',color:'sky'});
  const art=`<span class="mm-snapshot-art" aria-hidden="true">${preview.map(a=>mini(a.glyph,a.color)).join('')}</span>`;
  const amounts=wallets().map(([id,w])=>convert(balance(id),w.currency,c));
  const wealth = owner() && amounts.every(x=>x!==null) ? amounts.reduce((a,b)=>a+b,0) : null;
  const daySpent=spendingFor(dayRows);
  const month=monthStart(today);
  const monthEnd=shift(monthShift(today,1),-1);
  const income=summed(timebox(month,monthEnd,'income'),c);
  const expense=summed(timebox(month,monthEnd,'expense'),c);
  const weekly=`<section class="card"><div class="mm-between mm-week-head">${iconButton('back',t("Previous week"),'week','-1')}<span class="mm-hint">${esc(period)}</span>${iconButton('next',t("Next week"),'week','1')}</div>
    <div class="week">${days}</div><div class="mm-day-caption mm-hint">${dayRows.length ? `${dayRows.length} ${t("· Expenses")} ${valueText(daySpent,c)}` : t("No transactions on this day")}</div>
    <button type="button" class="mm-snapshot" data-act="${have?'dayList':'walletEdit'}" data-id="${day}">${tile(have?'calendar':'wallet')}<span class="mm-grow"><span class="mm-hint">${day===today?t("Today"):human(day)}</span><strong>${have?t("Daily transactions"):t("First wallet")}</strong></span>${art}<span class="mm-cta">${have?t("Open"):t("Create")}</span></button></section>`;
  const balanceCard=`<section class="card"><div class="mm-balance-head"><div class="mm-grow"><span class="mm-hint">${owner()?t("Total balance"):t("Shared wallet")+' · '+inviteAccessLabel(!canEdit())}</span><div class="mm-value">${owner()?valueText(wealth,c):esc(currentWallet(session.scope))}</div></div>${walletArt()}${iconButton(hidden()?'hidden':'eye',hidden()?t("Show amounts"):t("Hide amounts"),'hide')}</div>
    ${owner()&&wealth===null?`<p class="mm-hint">${t("Add exchange rates in Settings.")}</p>`:''}
    <div class="mm-split"><div><span class="mm-hint mm-cashflow-label">${mini('incoming','brand')} ${t("Monthly income")}</span><strong class="mm-income">${valueText(income,c)}</strong></div><div><span class="mm-hint mm-cashflow-label">${mini('outgoing','orange')} ${t("Monthly expenses")}</span><strong>${valueText(expense,c)}</strong></div></div></section>`;
  return pageHead(appName(),human(today,{weekday:'long',day:'numeric',month:'long'}),iconButton('settings',t("Settings"),'go','settings')) + weekly + balanceCard
    + `<section class="card"><div class="mm-card-head"><div class="mm-actions">${tile('chart','brand')}<div><span class="mm-hint">${esc(human(today,{month:'long',year:'numeric'}))}</span><h2>${t("Monthly expenses")}</h2></div></div>${iconButton('next',t("View statistics"),'go','stats')}</div>${hidden()?`<p class="mm-hint">${t("Amounts are hidden")}</p>`:spendingBars(month,monthEnd,c)}</section>`
    + (have?homeBudgets():'')
    + section(t("Recent transactions"),btn(t("All"),'go','operations','ghost sm')) + (txs().length?block(txs().slice(0,5).map(x=>txRow(x,{compact:true}))):empty(t("Add your first income or expense.")));
}
const firstChoice = label => ({id:'',label});
function labelUsage(includeScheduled=false) {
  const usage=new Map();
  const collect=(entries,kind)=>{
    for (const entry of entries) {
      for (const label of entry.labels || []) {
        if (!usage.has(label)) usage.set(label,{transactions:0,schedules:0});
        usage.get(label)[kind]++;
      }
    }
  };
  collect(Object.values(S.transactions),'transactions');
  if (includeScheduled) collect(Object.values(S.schedules).map(rule=>rule.entry),'schedules');
  return [...usage].sort(([a],[b])=>a.localeCompare(b,locale));
}
function filtered() {
  const query=q.trim().toLocaleLowerCase(locale);
  const labelOnly=query.startsWith('#');
  const match=labelOnly?query.slice(1).trim():query;
  return txs().filter(([,entry])=>{
    const labels=entry.labels || [];
    if ((walletFilter && ![entry.wallet,entry.to].includes(walletFilter)) || (txType && entry.type!==txType)
      || (catFilter && entry.category!==catFilter) || (labelFilter && !labels.includes(labelFilter))
      || (txFrom && entry.date<txFrom) || (txTo && entry.date>txTo)) return false;
    if (labelOnly) return labels.some(label=>label.toLocaleLowerCase(locale).includes(match));
    if (!match) return true;
    const c=S.categories[entry.category];
    return [nameOf(entry),currentWallet(entry.wallet),categoryName(c),c?.name,entry.note,...labels]
      .filter(Boolean).join(' ').toLocaleLowerCase(locale).includes(match);
  });
}
function txGroups() {
  const groups = new Map();
  for (const pair of filtered()) {
    const date=pair[1].date;
    if (!groups.has(date)) groups.set(date,[]);
    groups.get(date).push(pair);
  }
  return groups.size ? Array.from(groups,([date,rows])=>section(human(date,{weekday:'short',day:'numeric',month:'long',year:'numeric'})) + block(rows.map(x=>txRow(x,{select:selectionMode})))).join('')
    : empty(t("No transactions found."));
}
function operationsPage() {
  const labels=labelUsage().map(([id])=>({id,label:labelText(id),icon:'tag',color:'violet'}));
  const filters = `<section class="card mm-form">
    <label>${t("Search")}<input class="field" id="mm-search" type="search" placeholder="${t("Name, category, or #label")}" value="${esc(q)}"></label>
    <div class="mm-filter">${choose('wallet',[firstChoice(t("All wallets")),...walletChoices(true)],walletFilter,'data-filter="wallet"',t("Wallet"))}
    ${choose('category',[firstChoice(t("All categories")),...catChoices()],catFilter,'data-filter="category"',t("Category"))}</div>
    ${labels.length?`<div class="mm-label-filter">
      ${choose('label',[firstChoice(t('All labels')),...labels],labelFilter,'data-filter="label"',t('Labels'))}
      ${owner()?iconButton('settings',t('Manage labels'),'go','settings/labels'):''}</div>`:''}
    ${seg([['',t("All")],['expense',t("Expenses")],['income',t("Income", "Доходы")],...(owner()?[['transfer',t("Transfers")]]:[])],txType,'txType')}
    <div class="mm-grid2">${fLabel(t("From"),dateControl('from',txFrom,'data-filter="from"'))}${fLabel(t("To"),dateControl('to',txTo,'data-filter="to"'))}</div>
    </section>`;
  const bulkbar= selectionMode ? `<div class="mm-between mm-selection"><span id="mm-selected" class="mm-hint" role="status">${t("Selected:")} ${selected.size}</span><div class="mm-actions">${btn(t("Actions"),'bulkForm','','tinted sm',!selected.size)}${btn(t("Done"),'selectMode','','ghost sm')}</div></div>` : '';
  const selectionButton=owner()?iconButton(selectionMode?'close':'checkCircle',selectionMode?t('Cancel selection'):t('Select transactions'),'selectMode'):'';
  return pageHead(t("Transactions"),t("Income and expense history"),selectionButton) + filters + bulkbar
    + `<div id="mm-operations">${txGroups()}</div>`;
}
function budgetWindow(b) {
  if (b.period==='custom') return [b.from,b.until];
  if (!b.start) {
    if (b.period==='weekly') return [monday(today),shift(monday(today),6)];
    if (b.period==='yearly') return [today.slice(0,4)+'-01-01',today.slice(0,4)+'-12-31'];
    return [monthStart(today),shift(monthShift(today,1),-1)];
  }
  const ref=today<b.start?b.start:today;
  if (b.period==='weekly') {
    const elapsed=Math.floor((dateObj(ref)-dateObj(b.start))/86400000);
    const from=shift(b.start,Math.floor(elapsed/7)*7);
    return [from,shift(from,6)];
  }
  const monthly=b.period==='monthly';
  const base=monthly?monthStart(ref):ref.slice(0,4)+b.start.slice(4,7)+'-01';
  const anchor=Number(b.start.slice(8));
  const inside = first => shift(first,Math.min(anchor,Number(shift(monthShift(first,1),-1).slice(8)))-1);
  const step=monthly?1:12;
  const first=inside(base)>ref?monthShift(base,-step):base;
  return [inside(first),shift(inside(monthShift(first,step)),-1)];
}

function budgetStatus(b) {
  const [from,to]=budgetWindow(b);
  const walletIds=b.wallets || (b.wallet?[b.wallet]:[]);
  const categoryIds=b.categories || (b.category?[b.category]:[]);
  const spent=summed(timebox(from,to,'expense',walletIds,categoryIds),b.currency);
  const remain=spent===null?null:b.limit-spent;
  const ratio=spent===null?null:spent/b.limit;
  return {from,to,walletIds,categoryIds,spent,remain,ratio};
}
function budgetProgress(ratio,label) {
  if (hidden() || ratio===null) return '';
  const fill=Math.min(1,ratio);
  return `<div class="pbar mm-pbar ${ratio>=.75?'over':''}" style="--p:${fill}" role="progressbar"
    aria-label="${esc(label)}" aria-valuenow="${Number((fill*100).toFixed(2))}" aria-valuetext="${esc(smallPercent(ratio))}"><i></i></div>`;
}
function homeBudgets() {
  const budgets=rowList('budgets');
  if (!budgets.length && !owner()) return '';
  const rows=budgets.slice(0,3).map(([,b])=>{
    const {spent,remain,ratio,categoryIds}=budgetStatus(b);
    const category=categoryIds.length===1?S.categories[categoryIds[0]]:null;
    return `<div class="mm-budget-shortcut">${mini(category?.icon||'target',category?.color||'gold')}
      <div class="mm-grow"><div class="mm-between"><span class="mm-grow">${esc(b.name)}</span><span class="mm-hint">${remain===null?t("Rate needed"):valueText(spent,b.currency)+' / '+money(b.limit,b.currency)}</span></div>
      ${budgetProgress(ratio,b.name)}</div></div>`;
  }).join('');
  return `<section class="card mm-budget-summary"><div class="mm-card-head"><div class="mm-actions">${tile('target','gold')}<h2>${t("Budgets")}</h2></div>
     ${budgets.length?btn(t("All"),'go','budgets','ghost sm'):btn(t("Create"),'budgetEdit','','tinted sm')}</div>${rows}</section>`;
}
function budgetCard(id,b) {
  const {from,to,walletIds,categoryIds,spent,remain,ratio}=budgetStatus(b);
  const category=categoryIds.length===1?S.categories[categoryIds[0]]:null;
  const days=today<=to?Math.round((dateObj(to)-dateObj(today<from?from:today))/86400000)+1:0;
  const info=[walletIds.length?walletIds.map(currentWallet).join(', '):t("All wallets"),
    categoryIds.length?categoryIds.map(id=>categoryName(S.categories[id])).join(', '):t("All expenses")].join(' · ');
  return `<section class="card">
   <div class="mm-card-head"><div class="mm-actions">${tile(category?.icon||'target',category?.color||'gold')}<div><span class="mm-hint">${esc(info)}</span><h2>${esc(b.name)}</h2></div></div>${owner()?iconButton('pencil',t("Edit budget"),'budgetEdit',id):''}</div>
   <div class="mm-between"><strong class="${!hidden()&&ratio>=.9?'mm-danger':!hidden()&&ratio>=.75?'mm-warning':'mm-token'}">${remain!==null?(remain<0?t("Over budget by "):t("Remaining: "))+money(Math.abs(remain),b.currency):t("Exchange rate needed")}</strong></div>
   ${budgetProgress(ratio,t("Budget used"))}
   <div class="mm-hint mm-budget-caption"><span>${valueText(spent,b.currency)} ${t("of")} ${money(b.limit,b.currency)}${ratio!==null&&!hidden()?' · '+smallPercent(ratio):''}</span>
   ${days&&remain!==null&&remain>=0?`<span>${money(Math.floor(remain/days),b.currency)+t(" / day")}</span>`:''}</div>
   <p class="mm-hint">${human(from)} – ${human(to)}</p></section>`;
}
function budgetPage() {
  return pageHead(t("Budgets"),t("Spending limits"),owner()?iconButton('plus',t("New budget"),'budgetEdit'):'')
    + (rowList('budgets').length ? rowList('budgets').map(([id,b])=>budgetCard(id,b)).join('') : empty(t("No budgets yet.")))
    + (owner()?budgetPlans():'');
}
const DAY_MS=86400000;
const reportCards=[
  ['summary','Key figures','chart','brand'],
  ['comparison','Period comparison','calendar','violet'],
  ['cashFlow','Cash flow','swap','teal'],
  ['balance','Balance history','wallet','brand'],
  ['heatmap','Spending calendar','calendar','orange'],
  ['labels','Labels','tag','violet'],
  ['categories','Category breakdown','tag','sky'],
];
const dayCount=(start,end)=>Math.max(0,Math.round((dateObj(end)-dateObj(start))/DAY_MS)+1);
const toDate=(end)=>end<today?end:today;
const reportPeriodOptions=()=>Object.entries(<?= jsonText(REPORT_PERIODS) ?>).map(([id,label])=>({id,label:t(label)}));
const calendarReportPeriods={
  week:['week',0],lastWeek:['week',-1],month:['month',0],lastMonth:['month',-1],
  quarter:['quarter',0],lastQuarter:['quarter',-1],year:['year',0],lastYear:['year',-1],
};
function calendarReportBounds(unit,date,offset) {
  if (unit==='week') {
    const from=shift(monday(date),offset*7);
    return [from,shift(from,6)];
  }
  const months={month:1,quarter:3,year:12}[unit];
  const monthIndex=Number(date.slice(5,7))-1;
  const from=monthShift(date,offset*months-monthIndex%months);
  return [from,shift(monthShift(from,months),-1)];
}
function reportBuckets(from,to,limit=12) {
  const length=dayCount(from,to);
  const number=Math.min(limit,length);
  return Array.from({length:number},(_,i)=>[
    shift(from,Math.floor(i*length/number)),
    shift(from,Math.floor((i+1)*length/number)-1),
  ]);
}
function analyticsHead(title,glyph,color,subtitle='') {
  return `<div class="mm-card-head mm-analytics-head"><div class="mm-actions">${tile(glyph,color)}
    <div><h2>${esc(title)}</h2>${subtitle?`<span class="mm-hint">${esc(subtitle)}</span>`:''}</div></div></div>`;
}
function labelAnalytics(from,to,currency,rows) {
  const grouped=new Map();
  for (const pair of rows) {
    for (const label of pair[1].labels) {
      if (!grouped.has(label)) grouped.set(label,[]);
      grouped.get(label).push(pair);
    }
  }
  const masked=hidden();
  const metrics=[...grouped].map(([label,entries])=>({label,count:entries.length,total:masked?null:summed(entries,currency)}))
    .sort((a,b)=>(b.total??-1)-(a.total??-1)||b.count-a.count||a.label.localeCompare(b.label,locale));
  const max=metrics.reduce((highest,item)=>Math.max(highest,item.total??0),0);
  const renderLabel=({label,count,total})=>`<button type="button" class="mm-report-label" data-act="reportLabel" data-id="${esc(label)}">
    ${mini('tag','violet')}<span class="mm-grow"><strong>${esc(labelText(label))}</strong>
      <span class="mm-meta">${t('Transactions')}: ${count}</span>
      ${max&&total>0?`<span class="mm-report-label-bar" aria-hidden="true"><i style="width:${100*total/max}%"></i></span>`:''}</span>
    ${pill('',masked?'••••':valueText(total,currency))}${icon('next','mm-chev')}</button>`;
  const first=metrics.slice(0,5).map(renderLabel).join('');
  const rest=metrics.slice(5);
  const overlap=rows.some(([,entry])=>entry.labels.length>1);
  return `<section class="card mm-analytics mm-label-report" aria-label="${t('Labels')}">
    ${analyticsHead(t('Labels'),'tag','violet',chartDateRange(from,to))}
    ${seg([['expense',t('Expenses')],['income',incomeLabel()]],labelReportType,'labelReportType')}
    ${first?`<div class="mm-report-label-list">${first}</div>`:`<p class="mm-hint">${t('No labeled transactions in this period.')}</p>`}
    ${rest.length?`<details class="mm-report-label-more"><summary>${t('Show more labels')} (${rest.length})</summary>${rest.map(renderLabel).join('')}</details>`:''}
    ${overlap?`<p class="mm-hint">${t('Transactions with several labels appear under each one.')}</p>`:''}</section>`;
}
const incomeLabel=()=>t('Income','Доходы');
const signedMoney=(value,currency)=>value===null?'—':(value>0?'+':'')+money(value,currency);
const smallPercent=value=>new Intl.NumberFormat(locale,{style:'percent',maximumFractionDigits:1}).format(value);
function reportFigure(label,value) {
  return `<div class="mm-report-figure"><span class="mm-hint">${esc(label)}</span><strong>${esc(value)}</strong></div>`;
}
function summaryAnalytics(from,to,currency,rows) {
  const end=toDate(to);
  const actual=rows.filter(([,entry])=>entry.date<=end);
  const spending=actual.filter(([,entry])=>entry.type==='expense');
  const expenses=summed(spending,currency);
  const income=summed(actual.filter(([,entry])=>entry.type==='income'),currency);
  const days=dayCount(from,end);
  if (!days) return '';
  const calm=days-new Set(spending.map(([,entry])=>entry.date)).size;
  const savings=income!==null&&income>0&&expenses!==null?(income-expenses)/income:null;
  return `<section class="card mm-analytics">${analyticsHead(t('Key figures'),'chart','brand',chartDateRange(from,end))}
    <div class="mm-report-figures">
      ${reportFigure(t('Transactions'),actual.length)}
      ${reportFigure(t('No-spend days'),calm)}
      ${reportFigure(t('Daily spending'),valueText(expenses===null?null:Math.round(expenses/days),currency))}
      ${reportFigure(t('Savings rate'),hidden()?'••••':savings===null?'—':smallPercent(savings))}
    </div></section>`;
}
function comparisonBounds(from,to) {
  const end=toDate(to);
  const elapsed=dayCount(from,end);
  if (!elapsed || statRange==='all') return null;
  const calendar=calendarReportPeriods[statRange];
  const [previous,previousEnd]=calendar
    ? calendarReportBounds(calendar[0],from,-1)
    : [shift(from,-elapsed),shift(from,-1)];
  if (previous<'1900-01-01') return null;
  if (end===to) return {from,to:end,previous,previousEnd};
  const days=Math.min(elapsed,dayCount(previous,previousEnd));
  return {from,to:shift(from,days-1),previous,previousEnd:shift(previous,days-1)};
}
function comparisonAnalytics(from,to,currency,rows) {
  const range=comparisonBounds(from,to);
  if (!range) return '';
  const masked=hidden();
  const past=timebox(range.previous,range.previousEnd,'',statsWallet);
  const current=rows.filter(([,entry])=>entry.date<=range.to);
  const types=[['income',incomeLabel()],['expense',t('Expenses')]];
  const lines=types.map(([type,label])=>{
    const now=summed(current.filter(([,entry])=>entry.type===type),currency);
    const before=summed(past.filter(([,entry])=>entry.type===type),currency);
    const delta=now===null||before===null?null:now-before;
    const good=!masked&&delta!==null&&(type==='income'?delta>=0:delta<=0);
    const change=!masked&&delta!==null&&before>0?smallPercent(Math.abs(delta)/before):'';
    const old=valueText(before,currency);
    return `<div class="mm-compare-row">
      ${mini(type==='income'?'incoming':'outgoing',type==='income'?'brand':'orange')}
      <div class="mm-grow"><strong>${label}</strong><span class="mm-meta">${t('Previous:')} ${old}</span></div>
      <div class="mm-compare-values"><strong>${valueText(now,currency)}</strong>
        <span class="mm-meta ${good?'mm-income':''}">${masked?'••••':signedMoney(delta,currency)}${change?' · '+change:''}</span></div>
    </div>`;
  }).join('');
  return `<section class="card mm-analytics">${analyticsHead(t('Period comparison'),'calendar','violet',
    chartDateRange(range.from,range.to)+' / '+chartDateRange(range.previous,range.previousEnd))}
    <div class="mm-analytics-list">${lines}</div></section>`;
}
function cashFlowAnalytics(from,to,currency,rows) {
  if (hidden()) return `<section class="card mm-analytics">${analyticsHead(t('Cash flow'),'swap','teal')}<p class="mm-hint">${t('Amounts are hidden')}</p></section>`;
  const buckets=reportBuckets(from,to,8).map(([start,end])=>{
    const entries=rows.filter(([,entry])=>entry.date>=start&&entry.date<=end);
    return {start,end,income:summed(entries.filter(([,entry])=>entry.type==='income'),currency),
      expense:summed(entries.filter(([,entry])=>entry.type==='expense'),currency)};
  });
  const max=Math.max(1,...buckets.flatMap(b=>[b.income??0,b.expense??0]));
  const bar=(bucket,type)=>{
    const amount=bucket[type], label=type==='income'?incomeLabel():t('Expenses');
    const desc=chartDateRange(bucket.start,bucket.end)+' · '+label+' '+valueText(amount,currency);
    return `<button type="button" class="mm-chart-bar mm-flow-bar ${type}" data-act="chartBucket" data-chart-kind="${type}"
      data-start="${bucket.start}" data-end="${bucket.end}" aria-label="${esc(desc)}" aria-pressed="false">
      <i style="height:${Math.max(2,100*(amount??0)/max)}%"></i></button>`;
  };
  return `<section class="card mm-analytics">${analyticsHead(t('Cash flow'),'swap','teal')}
    <div class="mm-flow-key"><span><i></i>${incomeLabel()}</span><span><i></i>${t('Expenses')}</span></div>
    <figure data-time-chart data-chart-wallet="${esc(statsWallet)}" data-chart-currency="${currency}">
      <figcaption class="mm-chart-preview mm-hint" data-chart-preview>${t('Select a bar for details.')}</figcaption>
      <div class="mm-bars mm-flow" role="group" aria-label="${t('Cash flow')}">
        ${buckets.map(b=>`<div class="mm-flow-pair">${bar(b,'income')}${bar(b,'expense')}</div>`).join('')}
      </div>
      <div class="mm-plot-caption mm-hint"><span>${human(from)}</span><span>${human(to)}</span></div>
    </figure></section>`;
}
function spendingCalendar(from,to,currency,rows) {
  const end=toDate(to);
  if (from>end) return '';
  const oldest=shift(end,-55);
  const start=from>oldest?from:oldest;
  const spending=new Map();
  for (const [id,entry] of rows) {
    if (entry.type!=='expense'||entry.date<start||entry.date>end) continue;
    if (!spending.has(entry.date)) spending.set(entry.date,[]);
    spending.get(entry.date).push([id,entry]);
  }
  const days=Array.from({length:dayCount(start,end)},(_,i)=>{
    const date=shift(start,i);
    return {date,rows:spending.get(date)||[],total:summed(spending.get(date)||[],currency)};
  });
  const maximum=Math.max(1,...days.map(day=>day.total??0));
  const isHidden=hidden();
  const cells=days.map(day=>{
    const percent=!day.rows.length?0:(isHidden||day.total===null)?35:18+82*day.total/maximum;
    const label=chartDateRange(day.date,day.date)+(isHidden?'':' · '+valueText(day.total,currency));
    return `<button type="button" class="mm-heat-day${percent>=62?' high':''}" style="--heat:${percent}%"
      data-act="chartBucket" data-start="${day.date}" data-end="${day.date}" aria-label="${esc(label)}" aria-pressed="false">
      ${Number(day.date.slice(8))}</button>`;
  }).join('');
  const weekdays=['Mon','Tue','Wed','Thu','Fri','Sat','Sun'].map(d=>`<span>${t(d)}</span>`).join('');
  return `<section class="card mm-analytics">${analyticsHead(t('Spending calendar'),'calendar','orange',chartDateRange(start,end))}
    <figure data-time-chart data-chart-wallet="${esc(statsWallet)}" data-chart-type="expense" data-chart-currency="${currency}">
      <div class="mm-heat-grid" aria-hidden="true">${weekdays}</div>
      <div class="mm-heat-grid" role="group" aria-label="${t('Spending calendar')}">
        ${'<span aria-hidden="true"></span>'.repeat((dateObj(start).getUTCDay()+6)%7)}${cells}
      </div>
      <figcaption class="mm-chart-preview mm-hint" data-chart-preview>${t('Select a day for details.')}</figcaption>
    </figure></section>`;
}
function balanceSeries(dates,walletId,currency,includeWallets=false) {
  const accountIds=Object.keys(S.wallets).filter(id=>!walletId||id===walletId);
  const amounts=new Map(accountIds.map(id=>[id,S.wallets[id].opening]));
  const history=txs().reverse();
  let index=0;
  return dates.map(date=>{
    while (index<history.length&&history[index][1].date<=date) {
      const row=history[index++][1];
      if (amounts.has(row.wallet)) amounts.set(row.wallet,amounts.get(row.wallet)+(row.type==='income'?row.amount:-row.amount));
      if (row.type==='transfer'&&amounts.has(row.to)) amounts.set(row.to,amounts.get(row.to)+row.target);
    }
    const converted=accountIds.map(id=>convert(amounts.get(id),S.wallets[id].currency,currency));
    const total=converted.some(value=>value===null)?null:converted.reduce((a,b)=>a+b,0);
    return {date,total,accounts:includeWallets?[...amounts]:undefined};
  });
}
function balanceAnalytics(from,to,currency) {
  if (!owner()||!rowList('wallets').length) return '';
  const end=toDate(to);
  if (from>end) return '';
  const title=analyticsHead(t('Balance history'),'wallet','brand',chartDateRange(from,end));
  if (hidden()) return `<section class="card mm-analytics">${title}<p class="mm-hint">${t('Amounts are hidden')}</p></section>`;
  const dates=[...new Set([from,...reportBuckets(from,end,9).map(([,last])=>last)])];
  const points=balanceSeries(dates,statsWallet,currency);
  if (points.some(point=>point.total===null)) {
    return `<section class="card mm-analytics">${title}<p class="mm-hint">${t('Exchange rate needed')}</p></section>`;
  }
  return `<section class="card mm-analytics">${title}
    <figure data-balance-trend data-wallet="${esc(statsWallet)}" data-currency="${currency}" data-points="${esc(JSON.stringify(points.map(p=>p.total)))}">
      <figcaption class="mm-chart-preview mm-hint" data-balance-preview>${esc(chartDateRange(end,end)+' · '+money(points.at(-1).total,currency))}</figcaption>
      <div class="mm-trend-plot"><canvas width="600" height="156" aria-hidden="true"></canvas>
        <div class="mm-trend-targets" role="group" aria-label="${t('Balance history')}">
          ${points.map(p=>`<button type="button" data-act="balancePoint" data-date="${p.date}"
            aria-label="${esc(chartDateRange(p.date,p.date)+' · '+money(p.total,currency))}"></button>`).join('')}
        </div></div>
      <div class="mm-plot-caption mm-hint"><span>${human(from)}</span><span>${human(end)}</span></div>
    </figure></section>`;
}
function paintBalanceTrends() {
  for (const trend of document.querySelectorAll('[data-balance-trend]')) {
    const canvas=trend.querySelector('canvas'), context=canvas.getContext('2d');
    if (!context) continue;
    const values=JSON.parse(trend.dataset.points);
    const width=canvas.width,height=canvas.height;
    const low=Math.min(...values), span=Math.max(1,Math.max(...values)-low);
    const xs=values.map((_,i)=>(i+.5)*width/values.length);
    const ys=values.map(value=>height-18-(value-low)/span*(height-36));
    context.clearRect(0,0,width,height);
    const lineColor=getComputedStyle(canvas).color;
    const curve=()=>{
      context.moveTo(xs[0],ys[0]);
      for(let i=1;i<xs.length;i++) context.lineTo(xs[i],ys[i]);
    };
    if (xs.length>1) {
      const fill=context.createLinearGradient(0,0,0,height);
      fill.addColorStop(0,lineColor);
      fill.addColorStop(1,'transparent');
      context.beginPath();
      curve();
      context.lineTo(xs.at(-1),height);
      context.lineTo(xs[0],height);
      context.closePath();
      context.globalAlpha=.16;
      context.fillStyle=fill;
      context.fill();
      context.globalAlpha=1;
      context.beginPath();
      curve();
      context.lineWidth=4;
      context.lineJoin='round';
      context.strokeStyle=lineColor;
      context.stroke();
    }
    context.fillStyle=lineColor;
    for (let i=0;i<xs.length;i++){
      context.beginPath();
      context.arc(xs[i],ys[i],i===xs.length-1?6:3,0,Math.PI*2);
      context.fill();
    }
  }
}
function previewBalance(button) {
  button.closest('[data-balance-trend]').querySelector('[data-balance-preview]').textContent=button.getAttribute('aria-label');
}
function balanceDetails(button) {
  if (!owner()) return;
  const chart=button.closest('[data-balance-trend]');
  const currency=chart.dataset.currency, date=button.dataset.date;
  previewBalance(button);
  const [snapshot]=balanceSeries([date],chart.dataset.wallet,currency,true);
  showDialog(t('Balance on this date'),`<section class="card">
    <span class="mm-hint">${esc(chartDateRange(date,date))}</span>
    <div class="mm-value">${valueText(snapshot.total,currency)}</div>
  </section>`+block(snapshot.accounts.map(([id,value])=>{
    const w=S.wallets[id];
    return row(walletGlyph[w.kind],w.color,w.name,w.currency,'','',pill('',money(value,w.currency)));
  })));
}
function reportPreferencesForm() {
  const enabled=S.settings.reportCards||reportCards.map(([id])=>id);
  form(t('Customize statistics'),'reportPreferences','',
    fLabel(t('Default period'),choose('reportPeriod',reportPeriodOptions(),S.settings.reportPeriod||'month'))
    +`<div class="mm-panel-options">${reportCards.map(([id,label,glyph,color])=>`<label class="mm-panel-option">
      ${tile(glyph,color)}<span class="mm-grow">${t(label)}</span><input type="checkbox" name="reportCards" value="${id}" ${enabled.includes(id)?'checked':''}>
      <span class="mm-panel-switch" aria-hidden="true"></span></label>`).join('')}</div>`);
}

function reportBounds() {
  if (statRange==='custom') {
    const from=statsFrom||monthStart(today), to=statsTo||today;
    return from<=to?[from,to]:[to,from];
  }
  if (statRange==='all') {
    const all=txs().filter(([,t])=>matches(statsWallet,t.wallet,t.to));
    return [all.at(-1)?.[1].date||today,all[0]?.[1].date>today?all[0][1].date:today];
  }
  const days=statRange.match(/^days(7|14|30|90|365)$/);
  if (days) return [shift(today,1-Number(days[1])),today];
  const [unit,offset]=calendarReportPeriods[statRange]||calendarReportPeriods.month;
  return calendarReportBounds(unit,today,offset);
}
function reportPage() {
  const [from,to]=reportBounds();
  const c=S.settings.base;
  const entries=timebox(from,to,'',statsWallet).filter(([,entry])=>entry.type==='income'||entry.type==='expense');
  const incoming=entries.filter(([,entry])=>entry.type==='income');
  const outgoing=entries.filter(([,entry])=>entry.type==='expense');
  const income=summed(incoming,c), expense=summed(outgoing,c);
  const enabled=new Set(S.settings.reportCards || reportCards.map(([id])=>id));
  const panels=[];
  if (enabled.has('summary')) panels.push(summaryAnalytics(from,to,c,entries));
  if (enabled.has('comparison')) panels.push(comparisonAnalytics(from,to,c,entries));
  if (enabled.has('cashFlow')) panels.push(cashFlowAnalytics(from,to,c,entries));
  if (enabled.has('balance')) panels.push(balanceAnalytics(from,to,c));
  if (enabled.has('heatmap')) panels.push(spendingCalendar(from,to,c,entries));
  if (enabled.has('labels')) panels.push(labelAnalytics(from,to,c,labelReportType==='expense'?outgoing:incoming));
  if (enabled.has('categories')) {
    const metrics=categoryMetrics(statType==='expense'?outgoing:incoming,c);
    const sum=statType==='expense'?expense:income;
    panels.push(`<section class="card mm-analytics">${analyticsHead(t('Category breakdown'),'tag','sky')}
      ${seg([['expense',t('Expenses')],['income',incomeLabel()]],statType,'statType')}
      <div style="margin-top:14px">${categoryChart(metrics,sum,from,to,c)}</div>
      ${hidden()?'':spendingBars(from,to,c,statType,statsWallet)}</section>`);
    if (metrics.length) panels.push(section(t('By category'))+block(metrics.map(m=>row(m.c?.icon||'tag',m.c?.color,categoryName(m.c),'','categoryHistory',m.id,pill('',valueText(m.total,c))))));
  }
  const customize=owner()?iconButton('settings',t('Customize statistics'),'reportPreferences'):'';
  return pageHead(t("Statistics"),t("Income, expenses, and categories"),customize)+ `<div class="mm-filter" style="margin-bottom:10px">${choose('statsWallet',[firstChoice(t("All wallets")),...walletChoices(true)],statsWallet,'data-filter="statsWallet"',t("Statistics wallet"))}
      ${choose('statsRange',[...reportPeriodOptions(),{id:'custom',label:t('Custom range')}],statRange,'data-filter="statsRange"',t("Statistics period"))}</div>`
    + (statRange==='custom'?`<div class="mm-date-controls">${fLabel(t("From"),dateControl('statsFrom',statsFrom||monthStart(today),'data-filter="statsFrom"'))}
      ${fLabel(t("To"),dateControl('statsTo',statsTo||today,'data-filter="statsTo"'))}</div>`:'')
    + `<section class="card" style="margin-top:12px"><span class="mm-hint">${chartDateRange(from,to)}</span><div class="mm-value">${valueText(income===null||expense===null?null:income-expense,c)}</div><div class="mm-split"><div><span class="mm-hint">${incomeLabel()}</span><strong class="mm-income">${valueText(income,c)}</strong></div><div><span class="mm-hint">${t("Expenses")}</span><strong>${valueText(expense,c)}</strong></div></div></section>`
    + panels.join('');
}
function walletPage() {
  const active=wallets();
  const archived=wallets(true).filter(([,w])=>w.archived);
  const walletRows=items=>block(items.map(([id,w])=>row(walletGlyph[w.kind],w.color,w.name,
    kinds[w.kind]+' · '+w.currency,owner()?'walletDetails':'walletHistory',id,owner()?pill('',money(balance(id),w.currency)):'',
    walletArt(walletGlyph[w.kind],w.color,true))));
  const shared=session.shared || [];
  return pageHead(t("Wallets"),owner()?t("Cards, cash, and savings"):t("Available wallets"),owner()?iconButton('plus',t("Add wallet"),'walletEdit'):'')
    + (active.length ? walletRows(active) : shared.length?'' : empty(t("Create your first wallet.")))
    + (shared.length?section(t('Shared with you'))+block(shared.map(wallet=>row('link',wallet.color,wallet.name,
      [wallet.owner,wallet.currency,inviteAccessLabel(wallet.readOnly)].join(' · '),'openShared',wallet.id))):'')
    + (archived.length ? section(t("Archive")) + walletRows(archived) : '');
}
function walletDetails(id) {
  const w=S.wallets[id];
  if (!w) return walletPage();
  const invites= rowList('invites').filter(([,i])=>i.wallet===id);
  return pageHead(w.name, kinds[w.kind]+' · '+w.currency,
    iconButton('back',t("Back to wallets"),'go','wallets')+iconButton('pencil',t("Edit wallet"),'walletEdit',id))
    + `<section class="card"><div class="mm-balance-head"><div class="mm-grow"><span class="mm-hint">${t("Balance")}${w.archived?t(" · Archived"):''}</span><div class="mm-value">${money(balance(id),w.currency)}</div></div>${walletArt(walletGlyph[w.kind],w.color)}</div><div class="mm-actions" style="margin-top:14px">${btn(t("Transactions"),'walletHistory',id)}${!w.archived?btn(t("Add"),'walletTx',id):''}</div></section>`
    + section(t("Sharing"),w.archived?'':btn(t("Invite"),'inviteForm',id,'ghost sm'))
    + (invites.length ? block(invites.map(([key,i])=>row(i.readOnly?'eye':'link',i.readOnly?'sky':'teal',
      i.name,inviteAccessLabel(i.readOnly),'inviteAccessForm',key))) : empty(t("Only the owner has access.")));
}
function scheduledPayments() {
  return rowList('schedules').sort(([,a],[,b])=>Number(!a.next||a.paused)-Number(!b.next||b.paused)
    || a.next.localeCompare(b.next));
}
function scheduledRows(plans) {
  return block(plans.map(([id,{entry,next,period,paused}])=>{
    const category=S.categories[entry.category];
    const when=paused?t('Paused'):next?human(next,{day:'numeric',month:'short',year:'numeric'}):t('Completed');
    const currency=S.wallets[entry.wallet]?.currency;
    return row(entry.type==='transfer'?'swap':category?.icon||'clock',category?.color||'sky',nameOf(entry),
      [when,periods[period],currentWallet(entry.wallet)].join(' · '),'scheduleEdit',id,
      currency?pill(entry.type==='income'?'mm-income':'',money(entry.amount,currency)):'');
  }));
}
function budgetPlans() {
  const plans=scheduledPayments();
  const upcoming=plans.filter(([,rule])=>rule.next&&!rule.paused).slice(0,5);
  const actions=`<div class="mm-actions">${plans.length?btn(t('All'),'go','settings/plans','ghost sm'):''}
    ${iconButton('plus',t('New scheduled payment'),'scheduleEdit')}</div>`;
  return section(t('Scheduled'),actions)+(upcoming.length?scheduledRows(upcoming)
    :empty(t(plans.length?'No upcoming payments.':'No scheduled payments yet.')));
}
function plansPage() {
  const plans=scheduledPayments();
  const fromBudgets=routeTrail().at(-2)==='budgets';
  const back=iconButton('back',t(fromBudgets?'Back to Budgets':'Back to Settings'),'go',fromBudgets?'budgets':'settings');
  return pageHead(t('Scheduled'),t('Upcoming and recurring payments'),back+iconButton('plus',t('New scheduled payment'),'scheduleEdit'))
    + (plans.length?scheduledRows(plans):empty(t('No scheduled payments yet.')));
}
function settingsRows(query='') {
  const signOut=['shield','red',t('Sign out'),'','logout'];
  if (!owner()) return block([
    ...(session.workspace?[row('back','sky',t('My account'),'','openShared'),row('link','orange',t('Remove from my account'),'','leaveShareForm')]:[]),
    row('globe','sky',t('Language'),languageName(),'languageSettings'),
    row(...signOut),
  ]);
  const term=query.trim().toLocaleLowerCase(locale);
  const groups=[
    ...(term?[[t('Profile'),profileActions()]]:[]),
    [t('Display'),[
      ['sun','gold',t('Appearance and currency'),t('Theme, accent, and exchange rates'),'settingsEdit'],
      ['globe','sky',t('Language'),languageName(),'languageSettings'],
      ['chart','brand',t('Customize statistics'),t('Cards and default period'),'reportPreferences'],
    ]],
    [t('Finance management'),[
      ['tag','violet',t('Categories'),t('Names, colours, and icons'),'go','settings/categories'],
      ['tag','sky',t('Labels'),t('Find, rename, or remove labels'),'go','settings/labels'],
      ['clock','sky',t('Scheduled transactions'),t('Payments and recurring entries'),'go','settings/plans'],
    ]],
    [t('Data and access'),[
      ...(session.administration?[['shield','violet',t('Accounts'),t('Registration and account management'),'go','settings/accounts']]:[]),
      ['download','teal',t('Data'),t('Import, export, and backup'),'go','settings/data'],
      ['download','brand',t('Install app'),t('Add Money Manager to your home screen'),'installApp'],
    ]],
  ];
  return groups.map(([title,items])=>{
    const found=items.filter(([, ,name,desc])=>[title,name,desc].some(text=>text.toLocaleLowerCase(locale).includes(term)));
    return found.length?section(title)+block(found.map(item=>row(...item))):'';
  }).join('') || empty(t('No matching settings.'));
}
const profileName=()=>session.account?.name||S.profileName||'';
function profileCard() {
  const name=profileName();
  const initials=name.match(/(?:^|\s)\p{L}\p{M}*/gu)?.slice(0,2).map(letter=>letter.trim().toLocaleUpperCase(locale)).join('');
  const subtitle=session.account?`${t('Username')} · ${session.account.username}`:t('Profile');
  return `<button type="button" class="card mm-profile-card" data-act="go" data-id="settings/profile">
    <span class="mm-profile-avatar" aria-hidden="true">${initials?esc(initials):icon('family')}</span>
    <span class="mm-profile-copy"><strong>${esc(name||t('Profile'))}</strong>${name||session.account?`<span class="mm-meta">${esc(subtitle)}</span>`:''}</span>${icon('next','mm-chev')}</button>`;
}
function profileActions() {
  return [
    ['pencil','violet',t('Change name'),profileName(),'profileNameForm'],
    ['shield','sky',t('Change password'),'','passwordForm'],
    ...(rememberAvailable?[['shield','teal',t('Keep me signed in'),t(session.remembered?'On for this browser':'Off for this browser'),'rememberForm']]:[]),
    ['shield','red',t('Sign out'),'','logout'],
  ];
}
function profilePage() {
  return pageHead(t('Profile'),session.account?`${t('Username')} · ${session.account.username}`:'',iconButton('back',t('Back to Settings'),'go','settings'))
    +block(profileActions().map(item=>row(...item)));
}
function settingsPage() {
  const search=owner()?`<label class="mm-settings-search">${icon('search')}<input class="field" id="mm-settings-search" type="search" aria-label="${t('Search settings')}" placeholder="${t('Search settings')}"></label>`:'';
  const release=`<p class="mm-release">${t('App version')} · <a href="https://github.com/renat2985/money-manager/releases/tag/<?= APP_RELEASE ?>" target="_blank" rel="noopener"><?= APP_RELEASE ?></a></p>`;
  const pressureLink=<?= is_file(__DIR__.'/pressure.php')?'true':'false' ?>
    ?`<a class="btn ghost sm mm-app-switch" href="pressure.php" target="_self">${icon('heart')}MyWorld Pressure</a>`:'';
  return pageHead(t('Settings'),owner()?'':t('Guest access'),iconButton('back',t('Back to Home'),'go',''))
    +search+(owner()?profileCard():'')+`<div id="mm-settings-results">${settingsRows()}</div>`+pressureLink+release+sourceLink();
}
function accountsPage() {
  const {open,count,accounts}=session.administration;
  const status=open?t('Anyone can create an account.'):t('Other accounts are paused while this mode is off.');
  const members=accounts.map(account=>{
    const subtitle=account.username+(account.admin?' · '+t('Administrator'):account.deleting?' · '+t('Deletion pending'):'');
    return account.admin?row('shield','brand',account.name,subtitle)
      :account.deleting?`<div class="mm-row"><span class="mm-grow"><span>${esc(account.name)}</span><span class="mm-meta">${esc(subtitle)}</span></span>
      ${btn(t('Delete'), 'deleteAccountForm', account.id,'danger sm')}</div>`
      :row('shield','violet',account.name,subtitle,'accountActions',account.id);
  });
  return pageHead(t('Accounts'),'',iconButton('back',t('Back to Settings'),'go','settings'))
    + `<section class="card mm-form"><div class="mm-card-head"><div class="mm-actions">${tile('shield','violet')}
      <div><h2>${t('Multi-account mode')}</h2><p class="mm-hint">${status}</p></div></div></div>
      ${btn(session.accounts?t('Change access'):t('Enable multi-account mode'),'siteSettingsForm','','tinted')}</section>
      ${section(t('Registered accounts'),`<strong>${count}</strong>`)}`
    + (members.length?block(members):block([row('shield','brand',appName(),t('Administrator'))]));
}
function siteSettingsForm() {
  if (!session.administration) return;
  const initialize=!session.accounts;
  const fields=initialize
    ? fLabel(t('Your name'),textField('displayName','','autocomplete="name" maxlength="64" required'))
      + fLabel(t('Username'),textField('username','','autocomplete="username" autocapitalize="none" spellcheck="false" maxlength="40" required'))
      + `<p class="mm-hint">${t('You will sign in with this username and your current password.')}</p>`
    : '';
  form(t('Multi-account mode'),'siteSettings','',fields
    + check('open',t('Enable multi-account mode'),initialize || session.administration.open)
    + `<p class="mm-hint">${t('Turning this off pauses registration and access for other accounts. Their data is kept.')}</p>`);
}
function deleteAccountForm(id) {
  const account=session.administration?.accounts.find(item=>item.id===id);
  if (!account || account.admin) return;
  confirmForm(t('Delete account?'),
    t('Delete the account {name} and all its financial data?').replace('{name}',()=>account.name+' ('+account.username+')'),
    'deleteAccount',id,t('Delete account'));
}
function accountActions(id) {
  const account=session.administration?.accounts.find(item=>item.id===id);
  if (!account || account.admin || account.deleting) return;
  showDialog(account.name,`<div class="mm-form"><p class="mm-hint">${esc(account.username)}</p>
    ${btn(t('Change password'),'resetAccountPasswordForm',id,'tinted')}
    ${btn(t('Delete account'),'deleteAccountForm',id,'danger')}</div>`);
}
function resetAccountPasswordForm(id) {
  const account=session.administration?.accounts.find(item=>item.id===id);
  if (!account || account.admin || account.deleting) return;
  const passwordAttributes='type="password" minlength="10" maxlength="72" autocomplete="new-password" required';
  form(t('Set a new password'),'resetAccountPassword',id,
    `<p><strong>${esc(account.name)}</strong><span class="mm-meta">${esc(account.username)}</span></p>`
    + fLabel(t('Your administrator password'),textField('current','','type="password" maxlength="72" autocomplete="current-password" required'))
    + fLabel(t('New password'),textField('password','',passwordAttributes))
    + fLabel(t('Confirm new password'),textField('confirmation','',passwordAttributes))
    + `<p class="mm-hint">${t('The user will be signed out on all devices and will need the new password to sign in again.')}</p>`,
    t('Change password'));
}
function categoriesPage() {
  return pageHead(t("Categories"),t("Income and expenses"),iconButton('back',t("Back to Settings"),'go','settings')
    +iconButton('list',t('Sort categories'),'categorySort')+iconButton('plus',t("New category"),'categoryEdit'))
    + block(rowList('categories').map(([id,c])=>row(c.icon,c.color,categoryName(c),typeNames[c.type],'categoryEdit',id)));
}
function labelsPage() {
  const labels=labelUsage(true);
  return pageHead(t('Labels'),'',iconButton('back',t('Back to Settings'),'go','settings'))
    + (labels.length?block(labels.map(([label,counts])=>row('tag','violet',labelText(label),
      t('Transactions')+': '+counts.transactions+' · '+t('Scheduled')+': '+counts.schedules,'labelEdit',label))):empty(t('No labels yet.')));
}
function labelForm(label) {
  form(t('Rename label'),'renameLabel','',`<input type="hidden" name="label" value="${esc(label)}">`
    + fLabel(t('Label'),textField('name',label,'maxlength="300" required'))
    + `<div class="mm-actions">${btn(t('View transactions'),'labelHistory',label)}${btn(t('Remove label'),'removeLabelForm',label,'danger')}</div>`);
}
function removeLabelForm(label) {
  form(t('Remove label?'),'deleteLabel','',`<input type="hidden" name="label" value="${esc(label)}">
    <p class="mm-hint">${esc(t('Remove {label} from all transactions and schedules?').replace('{label}',()=>labelText(label)))}</p>`,t('Remove label'));
}
let categoryOrder=[];
let categoryDrag;
function categorySortForm() {
  categoryOrder=rowList('categories').map(([id])=>id);
  form(t('Sort categories'),'categoryOrder','',
    `<div class="mm-between"><p class="mm-hint">${t('Drag the handles to change the order.')}</p>${btn(t('Sort A–Z'),'categoryAZ')}</div><div class="mm-block mm-sort-list"></div>`);
  renderCategoryOrder();
}
function renderCategoryOrder(focus='',control='') {
  const list=dialog.querySelector('.mm-sort-list');
  if (!list) return;
  list.innerHTML=categoryOrder.map((id,index)=>{
    const category=S.categories[id];
    const label=categoryName(category);
    return `<div class="mm-sort-row" data-sort-id="${esc(id)}">${tile(category.icon,category.color)}
      <span class="mm-grow"><span>${esc(label)}</span><span class="mm-meta">${esc(typeNames[category.type])}</span></span>
      <div class="mm-sort-controls">
        <button type="button" class="iconbtn" data-act="categoryUp" data-id="${esc(id)}" aria-label="${esc(t('Move up')+': '+label)}" ${index===0?'disabled':''}>${icon('chevronUp')}</button>
        <button type="button" class="iconbtn" data-act="categoryDown" data-id="${esc(id)}" aria-label="${esc(t('Move down')+': '+label)}" ${index===categoryOrder.length-1?'disabled':''}>${icon('chevronDown')}</button>
        <button type="button" class="iconbtn mm-sort-handle" data-sort-handle aria-label="${esc(t('Drag to reorder')+': '+label)}">${icon('grip')}</button>
      </div></div>`;
  }).join('');
  if (focus) {
    const row=[...list.children].find(r=>r.dataset.sortId===focus);
    (row?.querySelector(`[data-act="${control}"]:enabled`)||row?.querySelector('[data-sort-handle]'))?.focus({preventScroll:true});
  }
}
function moveCategory(id,to,control='') {
  const from=categoryOrder.indexOf(id);
  if (from<0||to<0||to>=categoryOrder.length||from===to) return;
  categoryOrder.splice(from,1);
  categoryOrder.splice(to,0,id);
  renderCategoryOrder(id,control);
}
function dataPage() {
  return pageHead(t("Data"),t("Import and backups"),iconButton('back',t("Back to Settings"),'go','settings')) + block([
    ...(!session.accounts?[row('shield','sky',t('Storage location'),t('Path to the JSON file on this server'),'storageInfo')]:[]),
    row('download','teal',t("Import CSV"),t("Bank statement or Spendee export"),'importForm'),
    row('list','sky',t("Export CSV"),t("All transactions for Excel"),'export'),
    row('download','violet',t("Download backup"),t("JSON with wallets, transactions, photos, and settings"),'backup'),
    row('shield','orange',t("Restore from JSON"),t("Replace financial data with a backup"),'restoreForm')
  ]);
}

let registering=location.hash==='#register';
function installPromotion() {
  return `<section class="card app-install-banner"><div class="app-install-content">
    <img class="mm-install-icon" src="?app-icon=180&amp;v=<?= APP_ICON_VERSION ?>" width="46" height="46" alt="">
    <div class="app-install-copy"><h2>${esc(t('MyWorld Money on your Home Screen'))}</h2><p class="mm-hint">${esc(t('Open your finances with one tap.'))}</p></div>
    <button class="btn tinted sm app-install-action" type="button" data-act="installApp" aria-label="${esc(t('Install app'))}" aria-haspopup="dialog">${icon('download')}<span>${esc(t('Install'))}</span></button>
  </div></section>`;
}
function renderLogin(error='') {
  document.body.classList.add('no-tabbar');
  nav.hidden=true;
  const setup=session.setup;
  const register=session.registrationOpen && registering;
  const title=register?t('Create account'):setup?t('Save and sign in'):t('Sign in');
  const invitation=session.accounts && location.hash.startsWith('#invite=');
  app.innerHTML=`<article class="page mm-page mm-login">
   <div class="mm-login-top"><div class="mm-login-emblem" aria-hidden="true"><span>${icon('wallet')}</span>${icon('spark')}${icon('chart')}</div>${loginLanguageMenu()}</div>
   ${pageHead('MyWorld Money',setup?t("Set up Money Manager"):t("Personal finances"))}
   <section class="card"><form class="mm-form" id="login" data-account-action="${register?'register':'login'}">
   ${invitation?`<p class="mm-hint">${t(session.registrationOpen?'Sign in or create an account to add this shared wallet.':'Sign in to add this shared wallet.')}</p>`:''}
   ${register?fLabel(t('Your name'),textField('displayName','','autocomplete="name" maxlength="64" required')):''}
   ${session.accounts?fLabel(t('Username'),textField('username','','autocomplete="username" autocapitalize="none" spellcheck="false" maxlength="40" required')):''}
   ${register?`<p class="mm-hint">${t('Use 3 to 40 letters, numbers, dots, hyphens, or underscores for your username.')}</p>`:''}
   <label>${setup||register?t("Create a password"):t("Password")}<input class="field" name="password" type="password" autocomplete="${setup||register?'new-password':'current-password'}" minlength="${setup||register?10:1}" maxlength="72" required></label>
   <p class="mm-error" role="alert">${esc(error)}</p><button class="btn primary" type="submit">${title}</button>
   ${session.registrationOpen?btn(register?t('Back to sign in'):t('Create account'),'toggleSignup','','tinted'):''}
   </form></section>${installPromotion()}${sourceLink()}</article>`;
  syncInstallButtons();
}
function finishSignOut(result) {
  accept(result);
  resetFilters();
  registering=false;
  if (dialog.open) dialog.close();
  const url=new URL(location.href);
  url.searchParams.delete('workspace');
  url.hash='';
  history.replaceState({},'',url);
  render();
  window.scrollTo(0,0);
  const title=app.querySelector('.mm-login h1');
  if (title) {
    title.tabIndex=-1;
    title.focus({preventScroll:true});
  }
}
function route() {
  const hash=location.hash.slice(1);
  return hash.startsWith('invite=')||hash==='register'?'':hash;
}
function routeTrail() {
  const trail=history.state?.walletTrail;
  return Array.isArray(trail) && trail.at(-1)===route()?trail:[route()];
}
function writeRoute(trail,{replace=false,motion='PUSH'}={}) {
  const value=trail.at(-1);
  const url=value?'#'+value:location.pathname+location.search;
  const state={walletTrail:trail};
  if (replace) history.replaceState(state,'',url);
  else history.pushState(state,'',url);
  render(motion);
}
function render(navigation='PUSH') {
  if (!S.settings) {
    exitSelection();
    return renderLogin();
  }
  const wanted=route();
  const root=wanted.split('/')[0];
  const view = owner() && wanted.startsWith('wallets/') ? () => walletDetails(wanted.split('/')[1])
    : Object.assign(Object.create(null), {'':homePage, operations:operationsPage,budgets:budgetPage,stats:reportPage,wallets:walletPage,
      settings:settingsPage, ...(owner()?{'settings/profile':profilePage,'settings/categories':categoriesPage,'settings/labels':labelsPage,'settings/plans':plansPage,'settings/data':dataPage}:{}),
      ...(session.administration?{'settings/accounts':accountsPage}:{})})[wanted] || homePage;
  const motion=currentRoute===wanted?'':pageMotion('/'+currentRoute,'/'+wanted,navigation);
  if (currentRoute!==wanted) {
    exitSelection();
    window.scrollTo(0,0);
  }
  currentRoute=wanted;
  const workspace=session.workspace?`<div class="mm-between mm-shared-context"><span class="mm-hint">${t('Shared wallet')} · ${inviteAccessLabel(!canEdit())}</span>${btn(t('My account'),'openShared')}</div>`:'';
  app.innerHTML=`<article class="page mm-page ${motion?'v'+motion:''}">${workspace}${view()}</article>`;
  labelPickers(app);
  paintBalanceTrends();
  syncInstallButtons();
  nav.hidden=false;
  document.body.classList.remove('no-tabbar');
  const navItem=(id,glyph,label)=>`<button type="button" class="${id===root?'on':''}" ${id===root?'aria-current="page"':''} data-act="go" data-id="${id}"><span class="tab-ic">${icon(glyph)}</span><span>${label}</span></button>`;
  nav.innerHTML=navItem('','home',t("Home"))+navItem('budgets','target',t("Budgets"))
    + (canEdit()?`<button type="button" class="start" data-act="tx"><span class="cir">${icon('plus')}</span><span>${t("Add")}</span></button>`
      :navItem('operations','list',t('Transactions')))
    + navItem('stats','chart',t("Statistics"))+navItem('wallets','wallet',t("Wallets"));
}
let tabDestination;
function go(value,{tab=false}={}) {
  if (tabDestination!==undefined) {
    if (tab) tabDestination=value;
    return;
  }
  if (route()===value) { window.scrollTo(0,0); render(); return; }
  const trail=routeTrail();
  if (tab) {
    // The bottom tabs share one history entry. Only screens opened from it add depth.
    if (trail.length===1) writeRoute([value],{replace:true});
    else {
      tabDestination=value;
      history.go(1-trail.length);
    }
    return;
  }
  const ancestor=trail.lastIndexOf(value);
  if (ancestor>=0) history.go(ancestor-trail.length+1);
  else if (!value || route().startsWith(value+'/')) writeRoute([...trail.slice(0,-1),value],{replace:true,motion:'POP'});
  else writeRoute([...trail,value]);
}
function refreshTx() {
  const list=document.querySelector('#mm-operations');
  if (list) list.innerHTML=txGroups();
  const count=document.querySelector('#mm-selected');
  if (count) count.textContent=t("Selected: ")+selected.size;
  const actions=document.querySelector('#app [data-act=bulkForm]');
  if (actions) actions.disabled=!selected.size;
}
function showToast(message) {
  const toast=document.querySelector('#mm-toast');
  toast.textContent=message;
  toast.hidden=false;
  clearTimeout(toastTimer);
  toastTimer=setTimeout(()=>toast.hidden=true,3800);
}
const fLabel = (label,input) => input.startsWith('<span class="mm-picker"')
  ? `<div class="mm-field-group"><span>${esc(label)}</span>${input}</div>`
  : `<label><span>${esc(label)}</span>${input}</label>`;
const textField = (name,value='',attrs='') => `<input class="field" name="${name}" value="${esc(value)}" ${attrs}>`;
const check = (name,label,state) => `<label class="mm-check"><input type="checkbox" name="${name}" ${state?'checked':''}> ${esc(label)}</label>`;
const shortDate = value => value ? value.split('-').reverse().join(language==='en'?'/':'.')+(language==='lv'?'.':'') : t("dd/mm/yyyy");
function dateControl(name,value,attrs='') {
  return `<span class="mm-date">${icon('calendar')}<span class="mm-date-output" aria-hidden="true">${esc(shortDate(value))}</span>
    <input type="date" name="${name}" value="${esc(value)}" min="1900-01-01" max="2099-12-31" ${attrs}></span>`;
}
const dateField = (name,value) => dateControl(name,value,'required');
const amountField = (name,value='') => textField(name,value,`inputmode="decimal" maxlength="24" placeholder="${language==='en'?'0.00':'0,00'}" required`);
const fileField = (name,accept,attributes='') => `<input class="field" type="file" name="${name}" accept="${accept}" ${attributes}>`;
function syncDate(input) {
  const output=input.closest('.mm-date')?.querySelector('.mm-date-output');
  if (output) output.textContent=shortDate(input.value);
}
function typeChoices(active,allowTransfer) {
  const types=allowTransfer?Object.keys(entryTypes):['expense','income'];
  return `<fieldset class="mm-type-choices"><legend>${t("Type")}</legend>${types.map(type=>{
    const visual=entryTypes[type];
    return `<label data-color="${visual.color}"><input type="radio" name="type" value="${type}" ${type===active?'checked':''}><span>${icon(visual.icon)}${typeNames[type]}</span></label>`;
  }).join('')}</fieldset>`;
}
function receiptPicker() {
  return `<label><span>${t("Receipt photo")}</span><span class="mm-receipt-picker">
    <span data-receipt-icon>${tile('camera','teal')}</span><img class="mm-receipt-preview" data-receipt-preview alt="" hidden>
    <span class="mm-grow"><strong data-receipt-title>${t("Add a photo")}</strong><span class="mm-hint" data-receipt-subtitle>${t("Camera or photo library")}</span></span>${icon('next','mm-chev')}
    <input type="file" name="photo" accept="image/*" aria-label="${t("Receipt photo")}"></span></label>
    <p class="mm-hint" data-receipt-status role="status" hidden></p>`;
}
function updateKeyboardInset() {
  const {bottomInset,visualHeight}=sheetKeyboardInsets(window);
  for (const sheet of [dialog,pickerDialog]) {
    if (!sheet.open) continue;
    sheet.style.setProperty('--picker-keyboard-bottom',bottomInset+'px');
    sheet.style.setProperty('--picker-visual-height',visualHeight+'px');
  }
}
window.visualViewport?.addEventListener('resize',updateKeyboardInset);
window.visualViewport?.addEventListener('scroll',updateKeyboardInset);
function showDialog(title,content) {
  const opening=!dialog.open;
  if (opening) submitter=document.activeElement;
  dialog.innerHTML=`<div class="mm-sheet-handle" aria-hidden="true"><div class="grab"></div></div><div class="mm-sheet-head"><h3 id="mm-dialog-title" tabindex="-1" autofocus>${esc(title)}</h3>${iconButton('close',t("Close"),'close')}</div>${content}`;
  labelPickers(dialog);
  if (opening) dialog.showModal();
  dialog.querySelector("#mm-dialog-title").focus({preventScroll:true});
  dialog.scrollTop=0;
  updateKeyboardInset();
}
function form(title, action, id, fields, label=t("Save"), foot='') {
  showDialog(title,`<form class="mm-form kb-lift" data-action="${action}" data-id="${esc(id)}">
    <p class="mm-error" role="alert"></p>${fields}<button class="btn primary" type="submit">${esc(label)}</button>${foot}</form>`);
}
function viewTransaction(id) {
  const entry=S.transactions[id];
  if (!entry) return;
  const wallet=S.wallets[entry.wallet], category=S.categories[entry.category];
  const receipt=entry.hasReceipt?`<img class="mm-receipt" src="${esc(apiUrl('receipt',{id}))}" alt="${t('Attached receipt photo')}">`:'';
  showDialog(t('Transaction details'),`<section class="card mm-form">
    <div class="mm-actions">${tile(category?.icon||'tag',category?.color||'sky')}<div class="mm-grow">
    <strong>${esc(nameOf(entry))}</strong><span class="mm-meta">${esc(categoryName(category)+' · '+wallet.name)}</span></div></div>
    <div class="mm-value">${esc(money(entry.amount,wallet.currency))}</div>
    <span class="mm-hint">${esc(typeNames[entry.type]+' · '+human(entry.date,{day:'numeric',month:'long',year:'numeric'}))}</span>
    ${entry.note?`<p class="mm-read-note">${esc(entry.note)}</p>`:''}
    ${labelChips(entry.labels)}${receipt}</section>`);
}
function entryLabelField(value) {
  return `<div class="mm-field-group mm-entry-labels">
    <div class="mm-label-chips" role="group" aria-label="${esc(t('Selected labels'))}" data-entry-labels-selected hidden></div>
    ${fLabel(t('Labels'),textField('labels',value,`maxlength="300" placeholder="${esc(t('family, holiday'))}"`))}
    <div class="mm-label-chips mm-entry-label-suggestions" role="group" aria-label="${esc(t('Saved labels'))}" data-entry-labels-suggestions hidden></div>
    <p class="mm-hint mm-entry-label-status" role="status"></p>
  </div>`;
}
function bindEntryLabels(group) {
  const field=group.querySelector('input[name=labels]');
  const selected=group.querySelector('[data-entry-labels-selected]');
  const suggestions=group.querySelector('[data-entry-labels-suggestions]');
  const status=group.querySelector('.mm-entry-label-status');
  const ranked=labelUsage(true).sort(([,a],[,b])=>b.transactions+b.schedules-a.transactions-a.schedules).map(([label])=>label);
  const known=new Set(ranked);
  const getParts=()=>field.value.split(',').map(label=>label.trim());
  const searchText=label=>label.replace(/^#/,'').toLocaleLowerCase(locale);
  let searching=false;
  const hasDraft=parts=>searching&&!known.has(parts.at(-1));

  function refresh() {
    const parts=getParts();
    const draft=hasDraft(parts)?parts.pop():'';
    const attached=new Set(parts.filter(Boolean));
    const query=searchText(draft);
    const offers=(query?ranked.filter(label=>searchText(label).includes(query)):ranked).slice(0,8);
    selected.innerHTML=[...attached].map(label=>{
      const description=t('Remove {label} from this entry').replace('{label}',()=>labelText(label));
      return `<button type="button" class="mm-label-chip" data-remove-entry-label="${esc(label)}"
        aria-label="${esc(description)}"><span class="mm-entry-label-text">${esc(labelText(label))}</span><span aria-hidden="true">×</span></button>`;
    }).join('');
    selected.hidden=!attached.size;
    suggestions.innerHTML=offers.map(label=>`<button type="button" class="mm-label-chip" data-add-entry-label="${esc(label)}"
      aria-pressed="${attached.has(label)}"><span class="mm-entry-label-text">${esc(labelText(label))}</span></button>`).join('');
    suggestions.hidden=!offers.length;
  }

  field.addEventListener('input',()=>{searching=true;status.textContent='';refresh();});
  group.addEventListener('focusout',event=>{
    if (!searching||!event.relatedTarget||group.contains(event.relatedTarget)) return;
    searching=false;
    refresh();
  });
  group.addEventListener('click',event=>{
    const button=event.target.closest('button[data-remove-entry-label],button[data-add-entry-label]');
    if (!button||requestBusy) return;
    const selectedLabel=button.dataset.removeEntryLabel;
    const label=selectedLabel??button.dataset.addEntryLabel;
    const parts=getParts();
    const completing=selectedLabel===undefined&&hasDraft(parts)&&!!searchText(parts.at(-1));
    const removing=selectedLabel!==undefined||(!completing&&parts.includes(label));
    if (completing) parts.pop();
    const next=removing?parts.filter(value=>value!==label).join(', ')
      :[...new Set([...parts.filter(Boolean),label])].join(', ');
    if (!removing&&new TextEncoder().encode(next).length>300) {
      status.textContent=t('The label list is too long.');
      return;
    }
    const position=[...selected.children].indexOf(button);
    field.value=next;
    if (selectedLabel===undefined) searching=false;
    status.textContent='';
    refresh();
    const focus=selectedLabel!==undefined ? selected.children[position]||selected.lastElementChild
      : [...suggestions.children].find(item=>item.dataset.addEntryLabel===label)
        ||[...selected.children].find(item=>item.dataset.removeEntryLabel===label);
    (focus||field).focus({preventScroll:true});
  });
  refresh();
}
function transactionForm(id='', preWallet='', planned=false) {
  if (!canEdit()) return viewTransaction(id);
  const rule=planned?S.schedules[id]:null;
  const row=planned?rule?.entry:S.transactions[id];
  const available=wallets().length || (row && S.wallets[row.wallet]);
  if (!available) { 
    if (owner()) walletForm('',planned?'schedule':'tx');
    else showDialog(t("New transaction"),empty(t("This wallet is archived.")));
    return;
  }
  const eligible = wallets(true).filter(([id,w])=>!w.archived || [row?.wallet,row?.to].includes(id))
    .map(walletChoice);
  const wallet=row?.wallet || (eligible.some(w=>w.id===preWallet)?preWallet:eligible[0].id);
  const allowTransfer=owner() && eligible.length>=2;
  const type=row?.type || 'expense';
  const date=row?.date || (planned ? shift(today,1) : (day && route()===''?day:today));
  const minor=(row && decimal(row.amount,S.wallets[wallet].currency)) || '';
  const target=(row?.to && decimal(row.target,S.wallets[row.to].currency)) || '';
  const body=typeChoices(type,allowTransfer)
    + `<div class="mm-grid2 mm-entry-pair">${fLabel(t("Amount"),amountField('amount',minor))}${fLabel(t("Date"),dateField('date',date))}</div>`
    + fLabel(t("Wallet"),choose('wallet',eligible,wallet))
    + `<div data-box="category">${fLabel(t("Category"),choose('category',catChoices(type),row?.category || 'other'))}</div>`
    + `<div data-box="transfer" class="mm-grid2 mm-entry-pair">${fLabel(t("To wallet"),choose('to',eligible,row?.to || ''))}${fLabel(t("Amount received"),amountField('target',target))}</div>`
    + fLabel(t("Name"),textField('name',row?.name,`maxlength="100" placeholder="${t("For example, groceries")}"`))
    + entryLabelField(row?.labels?.join(', ') ?? (!planned&&route()==='operations'?labelFilter:''))
    + fLabel(t("Note"),`<textarea class="field area" name="note" maxlength="720" rows="2">${esc(row?.note)}</textarea>`)
    + (planned ? fLabel(t("Repeat"),choose('period',choices(Object.fromEntries(obj(periods).filter(([p])=>p!=='custom'))),rule?.period||'monthly'))
      + (id?check('paused',t("Paused"),rule?.paused):'')
      : receiptPicker()
        + (row?.hasReceipt?`<img class="mm-receipt" src="${esc(apiUrl('receipt',{id}))}" alt="${t("Attached receipt photo")}">${check('removeReceipt',t("Remove attached photo"),false)}`:''));
  form(planned?(id?t("Edit schedule"):t("New schedule")):(id?t("Edit transaction"):t("New transaction")),planned?'schedule':'transaction',id,body,t("Save"),
    id?btn(t("Delete"),planned?'deleteScheduleForm':'deleteTxForm',id,'danger'):'');
  const editor=dialog.querySelector('form');
  updateEntry(editor,eligible);
  bindEntryLabels(editor.querySelector('.mm-entry-labels'));
}
function updateEntry(formEl, eligible) {
  const {type,wallet,category,to,target}=formEl.elements;
  const transfer=type.value==='transfer';
  const categoryBox=formEl.querySelector('[data-box=category]');
  const transferBox=formEl.querySelector('[data-box=transfer]');
  const candidates=eligible || pickerOptions(wallet.closest('.mm-picker'));
  categoryBox.hidden=transfer;
  transferBox.hidden=!transfer;
  category.disabled=transfer;
  to.disabled=!transfer;
  const categories=catChoices(type.value);
  updatePicker(category,categories,categories.some(item=>item.id===category.value)?category.value:'other');
  const other=candidates.filter(w=>w.id!==wallet.value);
  updatePicker(to,other);
  const cross=transfer && S.wallets[wallet.value]?.currency!==S.wallets[to.value]?.currency;
  target.disabled=!cross;
  target.required=!!cross;
  target.closest('label').hidden=!cross;
  const [amountLabel]=formEl.elements.amount.closest('label').children;
  amountLabel.textContent=t("Amount · ")+(S.wallets[wallet.value]?.currency || '');
}
let followWallet = '';
function walletForm(id='', follow='') {
  followWallet=follow;
  const w=S.wallets[id];
  form(id?t("Edit wallet"):t("New wallet"),'wallet',id,
    fLabel(t("Name"),textField('name',w?.name,`maxlength="65" required placeholder="${t("For example, Cash")}"`))
    + fLabel(t("Type"),choose('kind',choices(kinds),w?.kind || 'card'))
    + `<div class="mm-grid2">${fLabel(t("Currency"),choose('currency',currencyChoices,w?.currency || S.settings.base))}${fLabel(t("Opening balance"),amountField('opening',w?decimal(w.opening,w.currency):'0'))}</div>`
    + fLabel(t("Colour"),choose('color',colorChoices,w?.color || 'brand'))
    + (id?check('archived',t("Archive wallet"),w.archived):''));
}
function categoryForm(id) {
  const c=S.categories[id];
  form(id?t("Change category"):t("New category"),'category',id,
    fLabel(t("Name"),textField('name',c?categoryName(c):'','maxlength="64" required'))
    + fLabel(t("Type"),choose('type',choices(typeNames).filter(x=>x.id!=='transfer'),c?.type || 'expense'))
    + `<div class="mm-grid2">${fLabel(t("Colour"),choose('color',colorChoices,c?.color || 'brand'))}${fLabel(t("Icon"),choose('icon',categoryIconChoices,c?.icon || 'tag'))}</div>`);
}
function budgetPicker(name,title,items,active) {
  return fLabel(title,`<span class="mm-picker" data-picker-name="${name}" data-multiple data-picker-options="${esc(JSON.stringify(items))}">
    ${active.map(id=>`<input type="hidden" name="${name}" value="${esc(id)}">`).join('')}
    <button type="button" class="field mm-picker-trigger" aria-haspopup="dialog">${pickerSummary(name,items,active)}</button></span>`);
}
function budgetForm(id) {
  const b=S.budgets[id];
  form(id?t("Edit budget"):t("New budget"),'budget',id,
    fLabel(t("Name"),textField('name',b?.name,`maxlength="64" required placeholder="${t("For example, Groceries")}"`))
    + budgetPicker('wallets',t("Wallets"),walletChoices(true),b?.wallets || (b?.wallet?[b.wallet]:[]))
    + budgetPicker('categories',t("Expense categories"),catChoices('expense'),b?.categories || (b?.category?[b.category]:[]))
    + `<div class="mm-grid2">${fLabel(t("Limit"),amountField('limit',b?decimal(b.limit,b.currency):''))}${fLabel(t("Period"),choose('period',choices(periods).filter(x=>x.id!=='once'),b?.period || 'monthly'))}</div>`
    + `<div data-budget-start>${fLabel(t("Recurrence start date"),dateControl('start',b?.start||''))}</div>`
    + `<div class="mm-grid2" data-budget-dates>${fLabel(t("Start"),dateField('from',b?.from||today))}${fLabel(t("End"),dateField('until',b?.until||shift(monthShift(today,1),-1)))}</div>`,
    t("Save"),id?btn(t("Delete"),'deleteBudgetForm',id,'danger'):'');
  updateBudget(dialog.querySelector('form'));
}
function updateBudget(formEl) {
  const fields=formEl.elements;
  const custom=fields.period.value==='custom';
  const dates=formEl.querySelector('[data-budget-dates]');
  dates.hidden=!custom;
  formEl.querySelector('[data-budget-start]').hidden=custom;
  fields.from.disabled=fields.until.disabled=!custom;
  fields.start.disabled=custom;
  const values=new FormData(formEl);
  const walletIds=values.getAll('wallets');
  const [label]=fields.limit.closest('label').children;
  label.textContent=t("Limit · ")+(walletIds.length===1 ? S.wallets[walletIds[0]].currency : S.budgets[formEl.dataset.id]?.currency || S.settings.base);
}

function settingsForm() {
  const s=S.settings;
  const needed = Array.from(new Set([s.base,...wallets(true).map(([,w])=>w.currency)])).filter(x=>x!=='EUR');
  const required = needed.map(c=>fLabel(t("1 EUR in ")+c,textField('rate_'+c,s.rates[c],'inputmode="decimal"')));
  const other = Object.keys(scales).filter(c=>c!=='EUR'&&!needed.includes(c)).map(c=>fLabel(t("1 EUR in ")+c,textField('rate_'+c,s.rates[c],'inputmode="decimal"')));
  form(t("Appearance and currency"),'settings','',
    fLabel(t('App name'),textField('appName',s.appName,'maxlength="60" placeholder="Money Manager"'))
    + fLabel(t("Theme"),choose('theme',choices({dark:t("Dark"),light:t("Light"),auto:t("System")}),s.theme))
    + fLabel(t("Accent"),choose('accent',accentChoices,s.accent))
    + fLabel(t("Base currency"),choose('base',currencyChoices,s.base))
    + check('hidden',t("Hide amounts on launch"),s.hidden)
    + `<p class="mm-hint">${t("Enter the value of 1 EUR in each wallet currency for your total balance and reports.")}</p>`
    + `<div class="mm-grid2">${required.join('')}</div><details><summary>${t("All exchange rates")}</summary><div class="mm-grid2">${other.join('')}</div></details>`);
}
function confirmForm(title, description, action, id='', label=t("Delete")) {
  form(title,action,id,`<p class="mm-hint">${esc(description)}</p>`,label);
}
function bulkForm() {
  if (!selected.size) { showToast(t("Select at least one transaction.")); return; }
  form(t("Bulk edit"),'bulk','',
    fLabel(t("Action"),choose('mode',choices({category:t("Change category"),label:t("Add label"),combine:t("Combine as a transfer"),delete:t("Delete selected")}),'category'))
    + `<div data-bulk="category">${fLabel(t("Category"),choose('category',catChoices(),'other'))}</div><div data-bulk="label" hidden>${fLabel(t("Label"),textField('label'))}</div><p class="mm-hint" hidden data-bulk="delete">${t("All selected transactions will be deleted.")}</p><p class="mm-hint" hidden data-bulk="combine">${t("Choose an expense and an income entry in different wallets on the same day.")}</p>`,
    t("Apply"));
}
const inviteAccessLabel = readOnly => readOnly?t('View only'):t('Can edit');
const inviteAccessHint = readOnly => readOnly
  ? t('Anyone with the link can view this wallet’s income and expenses.')
  : t('Anyone with the link can add, edit, and delete this wallet’s income and expenses.');
const inviteAccessFields = readOnly => check('readOnly',t('View only'),readOnly)
    + `<p class="mm-hint" data-invite-help>${inviteAccessHint(readOnly)}</p>`;
function inviteForm(id) {
  form(t("Invite to wallet"),'invite','',`<input type="hidden" name="wallet" value="${esc(id)}">`
    + fLabel(t("Guest name or access label"),textField('name','','maxlength="64" required'))
    + inviteAccessFields(true),t("Create link"));
}
function inviteAccessForm(id) {
  const invite=S.invites[id];
  if (!invite) return;
  form(invite.name,'inviteAccess',id,inviteAccessFields(invite.readOnly),t('Save'),
    btn(t('Revoke'),'revokeForm',id,'danger'));
}
function showInvitation(token,readOnly) {
  const link=new URL(location.href);
  link.searchParams.delete('workspace');
  link.hash='invite='+token;
  showDialog(t("Wallet link"),`<div class="mm-form"><p class="mm-hint">${inviteAccessLabel(readOnly)}</p>${fLabel(t("Access link"),textField('inviteUrl',link.href,'readonly'))}${btn(t("Copy"),'copyInvite','','primary')}</div>`);
}
function importForm() {
  if (!wallets().length) { walletForm('','import'); return; }
  csvDraft=null;
  form(t("Import CSV"),'importPreview','',
    fLabel(t("Wallet"),choose('wallet',walletChoices(),''))
    + fLabel(t("CSV file"),fileField('file','.csv,text/csv','required'))
    + `<p class="mm-hint">${t("Date and amount are required. Negative amounts are expenses. You can map the columns manually.")}</p>`
    + '<div data-csv-map></div>',t("Preview import"));
}
const csvNames={
  date:['Дата','date','booking date','transaction date','дата операции','datums','grāmatošanas datums'],
  amount:['Сумма','amount','sum','total','сумма операции','summa'],
  name:['Название','name','payee','merchant','from/to','description','details','описание','nosaukums','saņēmējs','maksājuma mērķis'],
  currency:['Валюта','currency','ccy','valūta'],
  type:['Тип','type','transaction type','tips','veids','darījuma veids'],
  category:['Категория','category','kategorija'],
  note:['Заметка','note','notes','comment','details','piezīme'],
  labels:['Метки','labels','tags','теги','atzīmes']
};
const csvFieldLabels={date:t('Date'),amount:t('Amount'),name:t('Name'),currency:t('Currency'),
  type:t('Type'),category:t('Category'),note:t('Note'),labels:t('Labels')};
function readCSV(text) {
  text=text.replace(/^\uFEFF/,'');
  const first=text.split(/\r?\n/)[0];
  const delimiter=[',',';','\t'].sort((a,b)=>first.split(b).length-first.split(a).length)[0];
  const result=[];
  let row=[], value='', quoted=false;
  for (let i=0;i<text.length;i++) {
    const ch=text[i];
    if (ch==='"') {
      if (quoted && text[i+1]==='"') { value+='"'; i++; }
      else if (quoted || value==='') quoted=!quoted;
      else value+=ch;
    } else if (!quoted && (ch===delimiter || ch==='\n' || ch==='\r')) {
      row.push(value.trim());
      value='';
      if (ch!==delimiter) {
        if (ch==='\r' && text[i+1]==='\n') i++;
        if (row.some(Boolean)) result.push(row);
        row=[];
      }
    } else value+=ch;
  }
  if (quoted) throw new Error(t("The CSV contains an unclosed quote."));
  if (value || row.length) {
    row.push(value.trim());
    if (row.some(Boolean)) result.push(row);
  }
  if (result.length<2 || result[0].length<2) throw new Error(t("Check the CSV header and rows."));
  return result;
}
const normalizeCSVHeader=value=>value.trim().toLocaleLowerCase(locale);
const csvFilterIndices=[1,2];
const csvProfileKey=header=>'myworld.csv.'+location.pathname+':'+(session.account?.username||'owner')+':'+JSON.stringify(header.map(normalizeCSVHeader));
let csvDraft=null;
async function inspectCSV(el, reset=false) {
  const box=el.querySelector('[data-csv-map]');
  box.innerHTML='';
  if (!el.elements.file.files[0]) return;
  const file=el.elements.file.files[0];
  if (file.size>2_500_000) throw new Error(t("The CSV must be smaller than 2.5 MB."));
  const [header,...data]=readCSV(await file.text());
  if (file!==el.elements.file.files[0]) return;
  let profile;
  try { profile=JSON.parse(localStorage.getItem(csvProfileKey(header))); } catch {}
  const mapping=header.map((name,index)=>({id:String(index),label:name||(t("Column ")+(index+1))}));
  const options=[firstChoice(t("Skip")),...mapping];
  const used=new Set();
  const columns=obj(csvNames).map(([field,names])=>{
    const detected=names.map(normalizeCSVHeader).map(alias=>header.findIndex((name,index)=>!used.has(index)&&normalizeCSVHeader(name)===alias)).find(index=>index>=0);
    if (detected!==undefined) used.add(detected);
    const suggested=detected===undefined?'':String(detected);
    return fLabel(csvFieldLabels[field],choose('col_'+field,options,(reset?null:profile?.columns?.[field])??suggested));
  }).join('');
  const filters=csvFilterIndices.map(i=>`<div class="mm-grid2">${
    fLabel(t("Skip column"),choose('filter_'+i,options,profile?.filters?.[i-1]?.column||''))
  }${fLabel(t("Equals"),textField('equals_'+i,profile?.filters?.[i-1]?.value||'','maxlength="80"'))}</div>`).join('');
  box.innerHTML=`<div class="mm-form"><p class="mm-hint">${data.length} ${t("rows. Check the columns before importing.")}</p>
    <div class="mm-grid2">${columns}</div>${btn(t("Detect columns again"),'resetCSVMapping','','ghost sm')}
    <details><summary>${t("Skip matching rows")}</summary><div class="mm-form mm-gap">${filters}
    <p class="mm-hint">${t("Both conditions must match when two are set.")}</p></div></details>
    ${check('saveCSVProfile',t("Save these columns and filters for this file format"),Boolean(profile))}</div>`;
  box.querySelector('details').open=Boolean(profile?.filters?.some(rule=>rule.column!==''));
  labelPickers(box);
  if (profile?.wallet && !reset) updatePicker(el.elements.wallet,walletChoices(),profile.wallet);
}
function csvDate(raw) {
  const iso=raw.match(/^(\d{4})[./-](\d{1,2})[./-](\d{1,2})(?:\b|T)/);
  if (iso) return [iso[1],iso[2].padStart(2,'0'),iso[3].padStart(2,'0')].join('-');
  const eu=raw.match(/^(\d{1,2})[./-](\d{1,2})[./-](\d{4}|\d{2})\b/);
  if (eu) return [eu[3].length===2?'20'+eu[3]:eu[3],eu[2].padStart(2,'0'),eu[1].padStart(2,'0')].join('-');
  return raw;
}
function csvAmount(raw) {
  let s=raw.trim().replace(/[\u00A0\u202F ]/g,'').replace(/^\((.*)\)$/,'-$1').replace(/^−/,'-').replace(/^\+/,'');
  if (s.includes(',') && s.includes('.')) {
    if (s.lastIndexOf(',')>s.lastIndexOf('.')) s=s.replaceAll('.','').replace(',','.');
    else s=s.replaceAll(',','');
  }
  return s.replace(',','.');
}
async function mappedCSV(el) {
  const file=el.elements.file.files[0];
  if (!file || file.size>2_500_000 || !el.elements.col_date?.value || !el.elements.col_amount?.value) {
    throw new Error(t("Map the required date and amount columns."));
  }
  if (el.elements.col_date.value===el.elements.col_amount.value) throw new Error(t("Date and amount must use different columns."));
  const [header,...rows]=readCSV(await file.text());
  const wallet=el.elements.wallet.value;
  const columns=Object.fromEntries(Object.keys(csvNames).map(key=>[key,el.elements['col_'+key].value]));
  const filters=csvFilterIndices.map(i=>({column:el.elements['filter_'+i].value,value:el.elements['equals_'+i].value.trim()}));
  if (filters.some(rule=>Boolean(rule.column)!==Boolean(rule.value))) throw new Error(t("Choose a column and a value for each filter."));
  const activeFilters=filters.filter(rule=>rule.column!=='');
  let skipped=0, filtered=0;
  const result=[];
  for (const [index,raw] of rows.entries()) {
    if (activeFilters.length&&activeFilters.every(rule=>normalizeCSVHeader(raw[Number(rule.column)]||'')===normalizeCSVHeader(rule.value))) {
      filtered++;
      continue;
    }
    const row={sourceLine:index+2};
    for (const [key,col] of obj(columns)) {
      if (col!=='') row[key]=raw[Number(col)] || '';
    }
    const kind=(row.type || '').toLocaleLowerCase(locale).replace(/[_-]/g,' ');
    if (kind.includes('transfer') || kind.includes('перевод') || kind.includes('pārskaitījum')) { skipped++; continue; }
    if (['expense','расход','debit','out','withdrawal','izdevums','izdevumi'].includes(kind)) row.type='expense';
    else if (['income','доход','credit','in','deposit','ienākums','ienākumi'].includes(kind)) row.type='income';
    else delete row.type;
    row.date=csvDate(row.date);
    row.amount=csvAmount(row.amount);
    result.push(row);
  }
  if (!result.length) throw new Error(t("The file contains no income or expenses to import."));
  return {rows:result,skipped,filtered,header,profile:{wallet,columns,filters}};
}
const csvReasons={column:'Based on the category column',name:'Based on the name',note:'Based on the note',
  history:'Based on past transactions',ambiguous:'Several categories match',unmatched:'No category suggested'};
const csvPageSize=20;
const csvNeedsReview=item=>!item.duplicate&&(item.possibleDuplicate||(!item.edited&&['ambiguous','unmatched'].includes(item.reason)));
function showCSVPreview(map,mapped,preview,version) {
  csvDraft={map,mapped,version,preview:preview.map(item=>({...item,include:!item.duplicate&&!item.possibleDuplicate})),page:0,review:false};
  map.hidden=true;
  const form=document.createElement('form');
  form.className='mm-form';
  form.dataset.action='import';
  form.innerHTML=`<p class="mm-error" role="alert"></p><p class="mm-hint" data-csv-summary role="status"></p>
    <div class="mm-actions">${btn(t("Back to columns"),'csvBack','','ghost sm')}
    ${btn(t("Needs review"),'csvReview')}</div><div class="mm-form" data-csv-items></div>
    <div class="mm-between" data-csv-pages></div><button class="btn primary" type="submit">${t("Import")}</button>`;
  dialog.append(form);
  dialog.querySelector('#mm-dialog-title').textContent=t("Preview import");
  csvDraft.form=form;
  renderCSVPreview();
  dialog.scrollTop=0;
  dialog.querySelector('#mm-dialog-title').focus({preventScroll:true});
}
function updateCSVSummary() {
  const {preview,mapped,form}=csvDraft;
  form.querySelector('[data-csv-summary]').textContent=[
    t("In this import")+' · '+preview.filter(item=>item.include).length,
    t("Needs review")+' · '+preview.filter(csvNeedsReview).length,
    t("Already imported")+' · '+preview.filter(item=>item.duplicate).length,
    ...(mapped.filtered?[t("Skipped by filter")+' · '+mapped.filtered]:[])
  ].join('   ');
}
function renderCSVPreview() {
  const draft=csvDraft;
  const {form,preview,review,mapped}=draft;
  const visible=preview.map((item,index)=>({item,index})).filter(({item})=>!review||csvNeedsReview(item));
  const pages=Math.max(1,Math.ceil(visible.length/csvPageSize));
  draft.page=Math.min(Math.max(0,draft.page),pages-1);
  const currency=S.wallets[mapped.profile.wallet].currency;
  const items=form.querySelector('[data-csv-items]');
  items.innerHTML=visible.slice(draft.page*csvPageSize,(draft.page+1)*csvPageSize).map(({item,index})=>{
    const status=item.duplicate?t("Already imported"):item.possibleDuplicate?t("Possible duplicate"):'';
    const reason=item.edited?'':(csvReasons[item.reason]?t(csvReasons[item.reason]):'')+(item.matchedText?' · '+item.matchedText:'');
    return `<article class="card mm-form"><div><strong>${esc(item.name||typeNames[item.type])}</strong>
      <div class="mm-hint">${esc(item.date+' · '+(item.type==='expense'?'−':'+')+money(item.amount,currency))}</div>
      ${item.note?'<div class="mm-hint">'+esc(item.note)+'</div>':''}</div>
      ${item.duplicate?'':fLabel(t("Category"),choose('csv_category_'+index,catChoices(item.type),item.category))}
      <div class="mm-hint" data-csv-reason="${index}">${esc([status,reason].filter(Boolean).join(' · '))}</div>
      ${item.duplicate?'':check('csv_include_'+index,t("Include in the import"),item.include)}</article>`;
  }).join('') || empty(t("No transactions found."));
  form.querySelector('[data-act=csvReview]').setAttribute('aria-pressed',String(review));
  form.querySelector('[data-csv-pages]').innerHTML=pages>1
    ?btn(t("Previous"),'csvPage','-1','ghost sm',draft.page===0)
      +`<span class="mm-hint">${draft.page+1} / ${pages}</span>`
      +btn(t("Next"),'csvPage','1','ghost sm',draft.page===pages-1)
    :'';
  labelPickers(items);
  updateCSVSummary();
}
function changeCSVPreview(field) {
  const matched=field.name.match(/^csv_(category|include)_(\d+)$/);
  if (!matched) return;
  const item=csvDraft.preview[Number(matched[2])];
  if (matched[1]==='category') {
    item.category=field.value;
    item.edited=true;
    csvDraft.form.querySelector('[data-csv-reason="'+matched[2]+'"]').textContent=item.possibleDuplicate?t("Possible duplicate"):'';
  } else item.include=field.checked;
  updateCSVSummary();
}
function exportCSV() {
  const safe=v=>{
    const value=String(v??'');
    const injection=/^[\x00-\x20]*[=+@-]/.test(value) && !/^-?\d+(?:[.,]\d+)?$/.test(value);
    return '"'+(injection?"'":'')+value.replaceAll('"','""')+'"';
  };
  const rows=[['Date','Type','Wallet','Currency','Amount','Target wallet','Target currency','Target amount','Name','Category','Note','Labels']];
  for (const [,t] of txs()) {
    const from=S.wallets[t.wallet], to=S.wallets[t.to];
    rows.push([t.date,t.type,from.name,from.currency,(t.type==='income'?'':'-')+decimal(t.amount,from.currency),to?.name,to?.currency,
      to?decimal(t.target,to.currency):'',t.name,t.category?categoryName(S.categories[t.category]):'',t.note,t.labels.join(', ')]);
  }
  const url=URL.createObjectURL(new Blob(['\uFEFF',rows.map(r=>r.map(safe).join(';')).join('\r\n')],{type:'text/csv;charset=utf-8'}));
  download(url,'money-manager-'+today+'.csv');
  setTimeout(()=>URL.revokeObjectURL(url),2000);
}
function download(url,name='') {
  const a=document.createElement('a');
  a.href=url;
  a.download=name;
  document.body.append(a);
  a.click();
  a.remove();
}
async function jpeg(file) {
  if (!file.type.startsWith('image/') || file.size>20_000_000) throw new Error(t("Choose an image up to 20 MB."));
  const url=URL.createObjectURL(file);
  try {
    const picture=new Image();
    picture.src=url;
    await picture.decode();
    const canvas=document.createElement('canvas');
    const ratio=Math.min(1,1000/Math.max(picture.naturalWidth,picture.naturalHeight));
    canvas.width=Math.max(1,Math.round(picture.naturalWidth*ratio));
    canvas.height=Math.max(1,Math.round(picture.naturalHeight*ratio));
    const ctx=canvas.getContext('2d');
    ctx.fillStyle='#fff';
    ctx.fillRect(0,0,canvas.width,canvas.height);
    ctx.drawImage(picture,0,0,canvas.width,canvas.height);
    for (const quality of [.84,.65,.45,.28]) {
      const result=canvas.toDataURL('image/jpeg',quality);
      if (result.length<440_000) return {data:result,canvas};
    }
    throw new Error(t("Choose a smaller image."));
  } finally { URL.revokeObjectURL(url); }
}
async function scanReceipt(el) {
  const status=el.querySelector('[data-receipt-status]');
  const file=el.elements.photo.files[0];
  const preview=el.querySelector('[data-receipt-preview]');
  const pictureIcon=el.querySelector('[data-receipt-icon]');
  el.querySelector('[data-receipt-title]').textContent=file?file.name:t("Add a photo");
  el.querySelector('[data-receipt-subtitle]').textContent=file?t("Tap to replace"):t("Camera or photo library");
  preview.hidden=true;
  preview.removeAttribute('src');
  pictureIcon.hidden=false;
  status.hidden=!file;
  if (!file) return;
  status.textContent=t("Processing photo…");
  let photo;
  try { photo=await jpeg(file); }
  catch (error) {
    if (el.elements.photo.files[0]===file) status.textContent=error.message;
    return;
  }
  if (el.elements.photo.files[0]!==file) return;
  preview.src=photo.data;
  preview.hidden=false;
  pictureIcon.hidden=true;
  let text='';
  try {
    if ('TextDetector' in window) {
      text=(await new window.TextDetector().detect(photo.canvas)).map(block=>block.rawValue).join('\n');
    } else if (session.ocr) {
      text=(await call('ocr',{action:'ocr',receipt:photo.data})).text;
    }
  } catch { /* The photo can still be saved when OCR is unavailable. */ }
  if (el.elements.photo.files[0]!==file) return;
  if (!text) {
    status.textContent=t("The photo will be attached. Enter the amount and date manually.");
    return;
  }
  const lines=text.split(/\r?\n/);
  let total='';
  for (const line of lines.filter(l=>/\b(total|summa|apmaksai|kopā)\b|итог|к оплате/i.test(l))) {
    const matches=line.match(/\d+[.,]\d{2}\b/g);
    if (matches) total=matches.at(-1);
  }
  const rawDate=text.match(/\b(?:20\d\d[./-]\d{1,2}[./-]\d{1,2}|\d{1,2}[./-]\d{1,2}[./-]20\d\d)\b/)?.[0];
  if (total && !el.elements.amount.value) el.elements.amount.value=total;
  if (rawDate && el.elements.date.value===today) {
    el.elements.date.value=csvDate(rawDate);
    syncDate(el.elements.date);
  }
  status.textContent=total||rawDate?t("Check the detected amount and date."):t("The photo will be attached. Enter the amount and date yourself.");
}
function exitSelection() {
  selected.clear();
  selectionMode=false;
}
function resetFilters() {
  walletFilter=txType=q=catFilter=labelFilter=txFrom=txTo='';
  exitSelection();
}
function showChartHistory(context) {
  resetFilters();
  ({start:txFrom,end:txTo,wallet:walletFilter,type:txType,category:catFilter,label:labelFilter=''}=context);
  dialog.close();
  go('operations');
}
const handlers={
  languageSettings, changeLanguage,
  installApp,
  siteSettingsForm,
  accountActions,
  resetAccountPasswordForm,
  deleteAccountForm,
  toggleSignup:()=>{registering=!registering;renderLogin();},
  openShared:id=>location.assign(workspaceUrl(id)),
  leaveShareForm:()=>confirmForm(t('Remove shared wallet?'),t('You can add it again using an active sharing link.'), 'leaveShare','',t('Remove from my account')),
  storageInfo:async()=>{
    const {path}=await call('storage');
    showDialog(t('Storage location'),`<div class="mm-form"><code class="mm-storage-path">${esc(path)}</code></div>`);
  },
  go:(id,button)=>{if(id==='operations')resetFilters();go(id,{tab:nav.contains(button)});},
  week:id=>{weekOffset+=Number(id);day=weekOffset===0?today:shift(monday(today),weekOffset*7);render();},
  day:id=>{day=id;render();},
  dayList:id=>{resetFilters();txFrom=txTo=id;go('operations');},
  hide:()=>{transientHidden=!hidden();render();},
  tx:id=>transactionForm(id),
  walletTx:id=>transactionForm('',id),
  walletEdit:id=>walletForm(S.wallets[id]?id:''),
  walletDetails:id=>go('wallets/'+id),
  walletHistory:id=>{resetFilters();walletFilter=id;go('operations');},
  budgetEdit:id=>budgetForm(id),
  categoryEdit:id=>categoryForm(id),
  labelEdit:labelForm,
  removeLabelForm,
  labelHistory:(id,button)=>{
    if (button.closest('.mm-chart-details')) return showChartHistory({...chartSelection,label:id});
    if (route()!=='operations') resetFilters();
    q='';
    labelFilter=id;
    if (dialog.open) dialog.close();
    go('operations');
  },
  categorySort:categorySortForm,
  categoryAZ:()=>{
    const collator=new Intl.Collator(locale,{sensitivity:'base'});
    categoryOrder.sort((a,b)=>collator.compare(categoryName(S.categories[a]),categoryName(S.categories[b])));
    renderCategoryOrder();
  },
  categoryUp:id=>moveCategory(id,categoryOrder.indexOf(id)-1,'categoryUp'),
  categoryDown:id=>moveCategory(id,categoryOrder.indexOf(id)+1,'categoryDown'),
  scheduleEdit:id=>transactionForm(id,'',true),
  settingsEdit:settingsForm,
  reportPreferences:reportPreferencesForm,
  profileNameForm:()=>form(t('Change name'),'profileName','',
    fLabel(t('Your name'),textField('displayName',profileName(),'autocomplete="name" maxlength="64" required'))),
  passwordForm:()=>form(t("Change password"),'password','',
    fLabel(t("Current password"),textField('current','','type="password" maxlength="72" autocomplete="current-password" required'))
    + fLabel(t("New password"),textField('password','','type="password" minlength="10" maxlength="72" autocomplete="new-password" required'))),
  rememberForm:()=>form(t('Keep me signed in'),'rememberDevice','',
    check('enabled',t('Keep me signed in on this device for 30 days'),session.remembered)
    + `<p class="mm-hint">${t('Signing out clears the remembered sign-in.')}</p>`),

  close:()=>dialog.close(),
  txType:id=>{txType=id;render();},
  statType:id=>{statType=id;render();},
  labelReportType:id=>{
    labelReportType=id;
    render();
    app.querySelector('[data-act=labelReportType][aria-pressed=true]')?.focus({preventScroll:true});
  },
  reportLabel:id=>{
    const [start,end]=reportBounds();
    openChartDetails({start,end,type:labelReportType,wallet:statsWallet,currency:S.settings.base,label:id});
  },
  chartBucket:(_,button)=>{
    previewBar(button,true);
    const chart=readChart(button.closest('[data-time-chart]'));
    openChartDetails({...chart,type:button.dataset.chartKind || chart.type,start:button.dataset.start,end:button.dataset.end});
  },
  balancePoint:(_,button)=>balanceDetails(button),
  chartCategory:(id,button)=>openChartDetails(readChart(button.closest('[data-category-chart]')),id),
  chartRing:(_,button,event)=>{
    const context=readChart(button.closest('[data-category-chart]'));
    const segments=JSON.parse(button.dataset.segments);
    const bounds=button.getBoundingClientRect();
    const x=event.clientX-bounds.left-bounds.width/2;
    const y=event.clientY-bounds.top-bounds.height/2;
    if (event.detail>0&&segments.length&&Math.hypot(x,y)>bounds.width*.34) {
      const position=(Math.atan2(x,-y)*100/(2*Math.PI)+100)%100;
      const match=segments.find(segment=>position>=segment.from&&position<segment.to);
      if (match) {openChartDetails(context,match.id);return;}
    }
    openChartDetails(context);
  },
  chartDrill:id=>openChartDetails(chartSelection,id),
  chartHistory:()=>showChartHistory(chartSelection),
  categoryHistory:id=>{resetFilters();catFilter=id;walletFilter=statsWallet;[txFrom,txTo]=reportBounds();txType=statType;go('operations');},
  selectMode:()=>{if(selectionMode)exitSelection();else selectionMode=true;render();},
  selectTx:id=>{if(selected.has(id))selected.delete(id);else selected.add(id);refreshTx();},
  bulkForm,
  inviteForm,
  inviteAccessForm,
  copyInvite:async()=>{
    const input=dialog.querySelector('[name=inviteUrl]');
    input.focus(); input.select();
    if (navigator.clipboard && window.isSecureContext) {await navigator.clipboard.writeText(input.value); showToast(t("Link copied."));}
    else if (document.execCommand('copy')) showToast(t("Link copied."));
    else showToast(t("Copy the selected link."));
  },
  deleteTxForm:id=>confirmForm(t("Delete transaction?"), t("This transaction will be removed from your history and totals."), 'deleteTransaction',id),
  deleteBudgetForm:id=>confirmForm(t("Delete budget?"), t("Your transaction history will be kept."), 'deleteBudget',id),
  deleteScheduleForm:id=>confirmForm(t("Delete schedule?"), t("Existing transactions will remain in your history."), 'deleteSchedule',id),
  revokeForm:id=>confirmForm(t("Revoke access?"), t("The link will no longer grant access to this wallet."), 'revoke',id,t("Revoke")),
  logout:()=>confirmForm(t("Sign out?"), t("You’ll need your password or a guest link to sign in again."), 'logout','',t("Sign out")),
  quickLogout:async(_,button)=>{
    if(requestBusy)return;
    requestBusy=true;
    button.disabled=true;
    try {finishSignOut(await saveChange({action:'logout',version:S.version}));}
    finally {requestBusy=false;button.disabled=false;}
  },
  importForm,
  resetCSVMapping:async(_,button)=>{
    const form=button.form;
    await inspectCSV(form,true);
    form.querySelector('.mm-error').textContent='';
    form.querySelector('[data-act=resetCSVMapping]')?.focus({preventScroll:true});
  },
  csvBack:()=>{
    const {map,form}=csvDraft;
    form.remove();
    map.hidden=false;
    csvDraft=null;
    const heading=dialog.querySelector('#mm-dialog-title');
    heading.textContent=t("Import CSV");
    heading.focus({preventScroll:true});
    dialog.scrollTop=0;
  },
  csvReview:()=>{csvDraft.review=!csvDraft.review;csvDraft.page=0;renderCSVPreview();},
  csvPage:id=>{csvDraft.page+=Number(id);renderCSVPreview();csvDraft.form.querySelector('[data-csv-summary]').scrollIntoView({block:'start'});},
  export:exportCSV,
  backup:()=>download(apiUrl('backup')),
  restoreForm:()=>form(t("Restore from JSON"),'restore','',
    fLabel(t("Backup file"),fileField('file','.json,application/json','required'))
    + check('confirmed',t("Replace current financial data and revoke guest links"),false),t("Restore"))
};
function setLoginLanguageOpen(menu, open) {
  menu.querySelector('.login-language-trigger').setAttribute('aria-expanded', String(open));
  menu.querySelector('.login-language-options').hidden = !open;
}
function closeLoginLanguageOutside(event) {
  const menu = document.querySelector('.login-language');
  if (menu && !menu.contains(event.target)) setLoginLanguageOpen(menu, false);
}
// A touch on non-interactive page content may never produce a click in iOS Safari.
document.addEventListener('touchstart', closeLoginLanguageOutside, {capture:true, passive:true});
document.addEventListener('pointerdown', closeLoginLanguageOutside, {capture:true, passive:true});
document.addEventListener('click', event => {
  const menu = document.querySelector('.login-language');
  if (!menu) return;
  const trigger = menu.querySelector('.login-language-trigger');
  if (trigger.contains(event.target)) {
    setLoginLanguageOpen(menu, trigger.getAttribute('aria-expanded') !== 'true');
  } else if (event.target.closest('.login-language-options [aria-current="true"]')) {
    event.preventDefault();
    setLoginLanguageOpen(menu, false);
    trigger.focus({preventScroll:true});
  } else if (!menu.contains(event.target)) {
    setLoginLanguageOpen(menu, false);
  }
});
document.addEventListener('keydown', event => {
  const menu = document.querySelector('.login-language');
  if (event.key === 'Escape' && menu && !menu.querySelector('.login-language-options').hidden) {
    event.preventDefault();
    setLoginLanguageOpen(menu, false);
    menu.querySelector('.login-language-trigger').focus({preventScroll:true});
  }
});
document.addEventListener('click',async event=>{
  const trigger=event.target.closest('.mm-picker-trigger');
  if (trigger) {
    openPicker(trigger);
    return;
  }
  const button=event.target.closest('button[data-act]');
  if (!button) return;
  try { await handlers[button.dataset.act]?.(button.dataset.id || '',button,event); }
  catch (error) { showToast(error.message); }
});
pickerDialog.addEventListener('click',event=>{
  if (event.target===pickerDialog || event.target.closest('[data-picker-close]')) {
    pickerDialog.close();
    return;
  }
  if (event.target.closest('[data-picker-done]')) {
    applyPicker([...activePicker.values]);
    return;
  }
  const button=event.target.closest('[data-picker-index]');
  if (!button) return;
  const value=activePicker.items[Number(button.dataset.pickerIndex)].id;
  if (!activePicker.multiple) {
    applyPicker([value]);
    return;
  }
  if (activePicker.values.has(value)) activePicker.values.delete(value);
  else activePicker.values.add(value);
  renderPickerRows();
  pickerDialog.querySelector('[data-picker-index="'+button.dataset.pickerIndex+'"]')?.focus({preventScroll:true});
});
pickerDialog.addEventListener('input',event=>{
  if (event.target.matches('[data-picker-search]')) renderPickerRows();
});
pickerDialog.addEventListener('keydown',event=>{
  const options=[...pickerDialog.querySelectorAll('[data-picker-index]')];
  if (!options.length || !['ArrowUp','ArrowDown','Home','End'].includes(event.key)) return;
  if (event.target.matches('[data-picker-search]') && ['Home','End'].includes(event.key)) return;
  event.preventDefault();
  const index=options.indexOf(document.activeElement);
  const position=event.key==='Home'||(index===-1&&event.key==='ArrowDown')?0:event.key==='End'||index===-1?options.length-1
    :(index+(event.key==='ArrowDown'?1:-1)+options.length)%options.length;
  options[position].focus();
});
pickerDialog.addEventListener('close',()=>{
  const trigger=activePicker?.trigger;
  activePicker=undefined;
  if (trigger?.isConnected) trigger.focus({preventScroll:true});
});
dialog.addEventListener('pointerdown',event=>{
  const handle=event.target.closest('[data-sort-handle]');
  if (handle && event.button===0) {
    const item=handle.closest('.mm-sort-row');
    const rows=[...item.parentElement.children];
    const rects=rows.map(row=>row.getBoundingClientRect());
    const from=rows.indexOf(item);
    event.preventDefault();
    handle.setPointerCapture(event.pointerId);
    categoryDrag={handle,rows,rects,from,to:from,id:event.pointerId,y:event.clientY,scroll:dialog.scrollTop};
    item.classList.add('mm-sort-dragging');
  }
});
dialog.addEventListener('pointermove',event=>{
  const drag=categoryDrag;
  if (!drag || drag.id!==event.pointerId) return;
  const bounds=dialog.getBoundingClientRect();
  if (event.clientY<bounds.top+46) dialog.scrollTop-=10;
  if (event.clientY>bounds.bottom-46) dialog.scrollTop+=10;
  const dy=event.clientY-drag.y+dialog.scrollTop-drag.scroll;
  const held=drag.rects[drag.from];
  const midpoint=held.top+held.height/2+dy;
  drag.to=drag.rects.reduce((n,r,i)=>n+(i!==drag.from&&r.top+r.height/2<midpoint?1:0),0);
  drag.rows.forEach((row,i)=>{
    const offset=i===drag.from?dy
      : drag.from<i&&i<=drag.to?-held.height
      : drag.to<=i&&i<drag.from?held.height:0;
    row.style.transform='translateY('+offset+'px)';
  });
});
function finishCategoryDrag(event) {
  const drag=categoryDrag;
  if (!drag || drag.id!==event.pointerId) return;
  categoryDrag=undefined;
  drag.rows.forEach(row=>{row.style.transform='';row.classList.remove('mm-sort-dragging');});
  if (event.type==='pointerup') moveCategory(categoryOrder[drag.from],drag.to);
}
dialog.addEventListener('pointerup',finishCategoryDrag);
dialog.addEventListener('pointercancel',finishCategoryDrag);
dialog.addEventListener('close',()=>{
  categoryDrag=undefined;
  if (submitter?.isConnected) submitter.focus({preventScroll:true});
});
function enableSheetSwipe(sheet) {
  let drag, dismissTimer;
  let blockClick=false;
  const noDrag='input[type=range], [role=slider], [data-sort-handle]';
  const mouseEditable='input, textarea, select, [contenteditable]';
  const topTolerance=1;
  const syncScroll=()=>sheet.classList.toggle('mm-sheet-scrolled',sheet.scrollTop>topTolerance);

  function begin(target,point,id,kind) {
    if (dismissTimer) return;
    drag=undefined;
    blockClick=false;
    syncScroll();
    const fromHandle=Boolean(target.closest('.mm-sheet-handle'));
    if (requestBusy || target.closest(noDrag) || (kind==='mouse' && target.closest(mouseEditable))
      || (!fromHandle && scrolledAboveTop(target,sheet,topTolerance))) return;
    const {clientX:x,clientY:y}=point;
    const bounds=sheet.getBoundingClientRect();
    if (x<bounds.left || x>bounds.right || y<bounds.top || y>bounds.bottom) return;
    drag={id,kind,x,y,fromHandle,lastY:y,time:performance.now(),vy:0,delta:0,locked:false};
  }
  function move(event,point) {
    if (requestBusy || (drag.kind==='touch' && !event.cancelable)) return finish(false);
    const dy=point.clientY-drag.y;
    if (!drag.locked) {
      const dx=Math.abs(point.clientX-drag.x);
      if (drag.kind==='touch' && dy>=4 && dy>dx*1.2 && dy<10) {
        if (!drag.fromHandle && scrolledAboveTop(event.target,sheet,topTolerance)) return finish(false);
        // Claim the initial downward movement before the browser starts a scroll.
        event.preventDefault();
        return;
      }
      if (dx<10 && Math.abs(dy)<10) return;
      if (dy<=dx*1.2 || (!drag.fromHandle && scrolledAboveTop(event.target,sheet,topTolerance))) return finish(false);
      drag.locked=true;
      blockClick=true;
      if (drag.kind==='mouse') sheet.setPointerCapture(drag.id);
      sheet.style.transition='none';
    }
    if (event.cancelable) event.preventDefault();
    const now=performance.now();
    if (now>drag.time) drag.vy=(point.clientY-drag.lastY)/(now-drag.time);
    drag.time=now;
    drag.lastY=point.clientY;
    drag.delta=Math.max(0,dy);
    sheet.style.transform=`translateY(${drag.delta}px)`;
  }
  function finish(released) {
    const motion=drag;
    drag=undefined;
    if (!motion?.locked) return;
    const vy=performance.now()-motion.time>80?0:motion.vy;
    const dismiss=released && !requestBusy && dismissesOnRelease({delta:motion.delta,vy,height:sheet.offsetHeight});
    const reduced=matchMedia('(prefers-reduced-motion: reduce)').matches;
    sheet.style.transition=reduced?'none':'transform .2s';
    sheet.style.transform=dismiss&&!reduced?'translateY(110%)':'';
    if (dismiss) {
      if (reduced) sheet.close();
      else dismissTimer=setTimeout(()=>{
        dismissTimer=undefined;
        if (sheet.open && !requestBusy) sheet.close();
        else sheet.style.removeProperty('transform');
      },180);
    }
  }
  sheet.addEventListener('touchstart',event=>{
    if (event.touches.length!==1) return finish(false);
    const touch=event.touches[0];
    begin(event.target,touch,touch.identifier,'touch');
  },{passive:true});
  sheet.addEventListener('touchmove',event=>{
    if (drag?.kind!=='touch') return;
    const touch=event.touches[0];
    if (event.touches.length!==1 || touch.identifier!==drag.id) return finish(false);
    move(event,touch);
  },{passive:false});
  sheet.addEventListener('touchend',event=>{
    if (drag?.kind!=='touch' || !Array.from(event.changedTouches).some(touch=>touch.identifier===drag.id)) return;
    if (drag.locked && event.cancelable) event.preventDefault();
    finish(true);
  },{passive:false});
  sheet.addEventListener('touchcancel',()=>{if (drag?.kind==='touch') finish(false);});
  sheet.addEventListener('pointerdown',event=>{
    if (event.pointerType==='mouse' && event.button===0) begin(event.target,event,event.pointerId,'mouse');
  });
  sheet.addEventListener('pointermove',event=>{
    if (drag?.kind==='mouse' && drag.id===event.pointerId) {
      if (event.buttons&1) move(event,event);
      else finish(false);
    }
  });
  const endMouse=event=>{
    if (drag?.kind==='mouse' && drag.id===event.pointerId) finish(event.type==='pointerup');
  };
  sheet.addEventListener('pointerup',endMouse);
  sheet.addEventListener('pointercancel',endMouse);
  sheet.addEventListener('lostpointercapture',endMouse);
  sheet.addEventListener('scroll',syncScroll,{passive:true});
  sheet.addEventListener('toggle',syncScroll);
  sheet.addEventListener('click',event=>{
    if (!blockClick || !event.detail) return;
    event.preventDefault();
    event.stopImmediatePropagation();
    blockClick=false;
  },true);
  sheet.addEventListener('cancel',event=>{if (requestBusy) event.preventDefault();});
  sheet.addEventListener('close',()=>{
    drag=undefined;
    clearTimeout(dismissTimer);
    dismissTimer=undefined;
    sheet.classList.remove('mm-sheet-scrolled');
    sheet.style.removeProperty('transform');
    sheet.style.removeProperty('transition');
  });
}
enableSheetSwipe(dialog);
enableSheetSwipe(pickerDialog);
dialog.addEventListener('keydown',event=>{
  const handle=event.target.closest('[data-sort-handle]');
  if (!handle || !['ArrowUp','ArrowDown'].includes(event.key)) return;
  event.preventDefault();
  const id=handle.closest('.mm-sort-row').dataset.sortId;
  moveCategory(id,categoryOrder.indexOf(id)+(event.key==='ArrowUp'?-1:1));
});
function previewReportControl(element) {
  const bar=element.closest('.mm-chart-bar,.mm-heat-day');
  if (bar) previewBar(bar);
  const point=element.closest('[data-act=balancePoint]');
  if (point) previewBalance(point);
}
app.addEventListener('pointerover',event=>{
  if (event.pointerType==='mouse') previewReportControl(event.target);
});
app.addEventListener('focusin',event=>previewReportControl(event.target));
document.addEventListener('input',event=>{
  if (event.target.id==='mm-search') {q=event.target.value;refreshTx();}
  if (event.target.id==='mm-settings-search') {
    document.querySelector('#mm-settings-results').innerHTML=settingsRows(event.target.value);
    syncInstallButtons();
  }
  if (event.target.matches('.mm-date input')) syncDate(event.target);
});
document.addEventListener('change',async event=>{
  const field=event.target;
  if (field.matches('.mm-date input')) syncDate(field);
  const filter=field.dataset.filter;
  if (filter==='wallet') walletFilter=field.value;
  if (filter==='category') catFilter=field.value;
  if (filter==='label') labelFilter=field.value;
  if (filter==='from') txFrom=field.value;
  if (filter==='to') txTo=field.value;
  if (filter?.startsWith('stats')) {
    if (filter==='statsRange') statRange=field.value;
    if (filter==='statsWallet') statsWallet=field.value;
    if (filter==='statsFrom') statsFrom=field.value;
    if (filter==='statsTo') statsTo=field.value;
    render();
  } else if (filter) refreshTx();
  if (!dialog.contains(field) || !field.form) return;
  const el=field.form;
  if (field.name==='readOnly') el.querySelector('[data-invite-help]').textContent=inviteAccessHint(field.checked);
  if (['transaction','schedule'].includes(el.dataset.action) && ['type','wallet','to','category'].includes(field.name)) updateEntry(el);
  if (el.dataset.action==='budget' && ['wallets','categories','period'].includes(field.name)) updateBudget(el);
  if (field.name==='mode') for (const box of el.querySelectorAll('[data-bulk]')) box.hidden=box.dataset.bulk!==field.value;
  if (field.name==='photo') await scanReceipt(el);
  if (el.dataset.action==='importPreview'&&field.name==='file') {
    try {await inspectCSV(el);el.querySelector('.mm-error').textContent='';}
    catch (error) {el.querySelector('.mm-error').textContent=error.message;}
  }
  if (csvDraft?.form===el) changeCSVPreview(field);
});
window.addEventListener('popstate',()=>{
  if (pickerDialog.open) pickerDialog.close();
  if (dialog.open) dialog.close();
  if (tabDestination===undefined) render('POP');
  else {
    const destination=tabDestination;
    tabDestination=undefined;
    writeRoute([destination],{replace:true,motion:'POP'});
  }
});
document.addEventListener('submit',async event=>{
  const el=event.target;
  if (el.id!=='login' && !el.dataset.action) return;
  event.preventDefault();
  if (requestBusy) return;
  requestBusy=true;
  const primary=el.querySelector('[type=submit]');
  primary.disabled=true;
  const errorEl=el.querySelector('.mm-error');
  errorEl.textContent='';
  try {
    const login=el.id==='login';
    const action=login?el.dataset.accountAction:el.dataset.action;
    const payload={...Object.fromEntries(new FormData(el)),action,id:el.dataset.id||'',version:S.version};
    let skipped=0;
    if (el.elements.photo) {
      const file=el.elements.photo.files[0];
      delete payload.photo;
      if (file) payload.receipt=(await jpeg(file)).data;
    }
    if (action==='settings') {
      payload.rates={};
      for (const key of Object.keys(payload)) {
        if (key.startsWith('rate_')) payload.rates[key.slice(5)]=payload[key].replace(',','.');
      }
      transientHidden=undefined;
    }
    if (action==='budget') {
      const fields=new FormData(el);
      payload.wallets=fields.getAll('wallets');
      payload.categories=fields.getAll('categories');
    }
    if (action==='categoryOrder') payload.order=[...categoryOrder];
    if (action==='invite'||action==='inviteAccess') payload.readOnly=el.elements.readOnly.checked;
    if (action==='siteSettings') payload.open=el.elements.open.checked;
    if (action==='rememberDevice') payload.enabled=el.elements.enabled.checked;
    if (action==='reportPreferences') payload.reportCards=new FormData(el).getAll('reportCards');
    if (action==='bulk') {
      payload.ids=Array.from(selected);
      if (payload.mode==='combine') payload.action='combineTransfers';
    }
    if (action==='importPreview') {
      const mapped=await mappedCSV(el);
      const result=await saveChange({action,version:payload.version,wallet:mapped.profile.wallet,rows:mapped.rows});
      if (el.isConnected&&dialog.open) showCSVPreview(el,mapped,result.preview,payload.version);
      return;
    }
    if (action==='import') {
      const {mapped,preview}=csvDraft;
      if (!preview.some(item=>item.include)) throw new Error(t("Select at least one row to import."));
      payload.wallet=mapped.profile.wallet;
      payload.version=csvDraft.version;
      payload.rows=mapped.rows.map((row,index)=>({...row,skip:!preview[index].include,categoryId:preview[index].category}));
      skipped=mapped.skipped;
    }
    if (action==='restore') {
      if (!el.elements.confirmed.checked) throw new Error(t("Confirm that you want to replace the current data."));
      const file=el.elements.file.files[0];
      if (!file || file.size>35_000_000) throw new Error(t("The backup must be smaller than 35 MB."));
      try {payload.backup=JSON.parse(await file.text());} catch {throw new Error(t("The file contains invalid JSON."));}
    }
    delete payload.file;
    const result=await saveChange(payload);
    if (result.reload) {
      location.reload();
      return;
    }
    if (result.left) {
      location.replace(workspaceUrl(''));
      return;
    }
    if (action==='logout') {
      finishSignOut(result);
      return;
    }
    if (action==='import') {
      const {header,profile}=csvDraft.mapped;
      try {
        const key=csvProfileKey(header);
        if (csvDraft.map.elements.saveCSVProfile?.checked) localStorage.setItem(key,JSON.stringify(profile));
        else localStorage.removeItem(key);
      } catch {}
    }
    accept(result);
    if (login && session.accounts) {
      if (currentWorkspace()) history.replaceState({},'',workspaceUrl(''));
      if (await joinFromHash()) return;
      registering=false;
    }
    if ((action==='renameLabel'||action==='deleteLabel') && labelFilter===payload.label) labelFilter=payload.name?.trim() || '';
    if (action==='reportPreferences') statRange=S.settings.reportPeriod;
    if (action==='bulk'||action==='restore') resetFilters();
    if (dialog.open) dialog.close();
    if (action==='wallet' && followWallet) {
      const follow=followWallet;
      followWallet='';
      render();
      if (follow==='import') importForm();
      else transactionForm('','',follow==='schedule');
    } else {
      render();
    }
    if (result.token) showInvitation(result.token,result.readOnly);
    else if (action==='import') showToast(t("Imported: ")+result.imported+(skipped?t(" · transfers skipped: ")+skipped:''));
    else if (action==='resetAccountPassword') showToast(t('User password updated.'));
    else if (!login) showToast(t("Saved."));
  } catch (error) {
    errorEl.textContent=error.message;
    if (error.code==='auth_required' && session.role==='owner') {
      const link=document.createElement('a');
      link.href=location.pathname;
      link.target='_blank';
      link.rel='noopener';
      link.textContent=t('Sign in in a new tab, then return to this form.');
      errorEl.append(' ',link);
    }
    errorEl.scrollIntoView({block:'nearest'});
  }
  finally { requestBusy=false; primary.disabled=false; }
});
async function joinFromHash() {
  const invitation=location.hash.match(/^#invite=((?:[a-f0-9]{24}\.)?[a-f0-9]{48})$/);
  if (!invitation || (session.accounts && !session.account)) return false;
  try {
    const result=await call('mutate',{action:'join',token:invitation[1]});
    if (result.workspace) {
      location.replace(workspaceUrl(result.workspace));
      return true;
    }
    accept(result);
  } catch (error) {
    showToast(error.message);
  }
  history.replaceState({},'',location.pathname+location.search);
  return false;
}
async function start() {
  try {
    accept(await call('state'));
    if (history.state?.walletUpdateHidden) {
      const {walletUpdateHidden,...state}=history.state;
      history.replaceState(state,'');
      transientHidden=walletUpdateHidden;
    }
    if (await joinFromHash()) return;
    render();
  } catch (error) {
    if (error.code==='workspace_unavailable') location.replace(workspaceUrl(''));
    else renderLogin(error.message);
  }
}
const editingInput = 'input, textarea, select, [contenteditable]:not([contenteditable=false])';
let pendingRefresh, reloadingApp=false;
function canRefreshSession() {
  return S.settings && !dialog.open && !pickerDialog.open && !requestBusy && !reloadingApp && !document.hidden
    && !document.activeElement?.closest(editingInput);
}
function refreshSession() {
  if (!canRefreshSession()) return Promise.resolve(false);
  if (!pendingRefresh) pendingRefresh=loadCurrentSession().finally(()=>{pendingRefresh=undefined;});
  return pendingRefresh;
}
async function loadCurrentSession() {
  const previous=session;
  try {
    const next=await call('state');
    if (previous!==session || !canRefreshSession()) return false;
    if (!selectionMode && /^[a-f0-9]{64}$/.test(next.appBuild) && next.appBuild!==loadedBuild) {
      if (hidden()) history.replaceState({...history.state,walletUpdateHidden:true},'');
      reloadingApp=true;
      showToast(t('Updating the app…'));
      location.reload();
      return 'reloading';
    }
    if (next.data?.version !== S.version || next.today !== today || next.role !== session.role || next.remembered !== session.remembered
          || next.canEdit !== session.canEdit || next.account?.username !== session.account?.username || next.account?.name !== session.account?.name
          || JSON.stringify(next.shared) !== JSON.stringify(session.shared)
          || JSON.stringify(next.administration) !== JSON.stringify(session.administration)) {
      accept(next);
      render();
    }
    return true;
  } catch (error) {
    if (error.code==='workspace_unavailable' && previous===session && canRefreshSession()) {
      location.replace(workspaceUrl(''));
    }
    return false;
  }
}
const pullStatus=document.querySelector('#mm-pull-status');
const refreshDistance=76;
let pageSwipe;
let showingRefresh=false;
function resetPageSwipe() {
  pageSwipe=undefined;
  app.classList.remove('mm-tab-swiping');
  app.style.removeProperty('--tab-swipe-offset');
  if (!showingRefresh) pullStatus.hidden=true;
}
function blocksTabSwipe(target) {
  if (target.closest('input, textarea, select, [data-sort-handle], .pressure-point, .mm-chart-bar')) return true;
  for (let element=target; element && element!==app; element=element.parentElement) {
    if (element.scrollWidth>element.clientWidth+1 && /^(auto|scroll)$/.test(getComputedStyle(element).overflowX)) return true;
  }
  return false;
}
async function refreshNow() {
  if (showingRefresh || !canRefreshSession()) return;
  showingRefresh=true;
  pullStatus.textContent=t('Refreshing…');
  pullStatus.hidden=false;
  try {
    const refreshed=await refreshSession();
    if (refreshed===true) showToast(t('Data refreshed.'));
    else if (canRefreshSession()) showToast(t('Could not refresh data. Please try again.'));
  } finally {
    showingRefresh=false;
    pullStatus.hidden=true;
  }
}
app.addEventListener('touchstart', event=>{
  resetPageSwipe();
  if (event.touches.length!==1 || showingRefresh || !canRefreshSession()
      || event.target.closest(editingInput)) return;
  const touch=event.touches[0];
  const tabs=[...nav.querySelectorAll('button[data-act="go"]')];
  const index=tabs.findIndex(button=>button.dataset.id===route());
  const insideEdges=touch.clientX>18 && touch.clientX<window.innerWidth-18;
  const horizontal=index>=0 && insideEdges && !selectionMode && !blocksTabSwipe(event.target);
  const vertical=window.scrollY<=1 && !scrolledAboveTop(event.target,app);
  if (horizontal||vertical) {
    pageSwipe={id:touch.identifier,x:touch.clientX,y:touch.clientY,tabs,index,horizontal,vertical,axis:'',distance:0};
  }
},{passive:true});
app.addEventListener('touchmove', event=>{
  const swipe=pageSwipe;
  if (!swipe) return;
  const touch=event.touches[0];
  if (event.touches.length!==1 || touch.identifier!==swipe.id || !canRefreshSession()) return resetPageSwipe();
  const dx=touch.clientX-swipe.x, dy=touch.clientY-swipe.y;
  if (!swipe.axis) {
    if (Math.max(Math.abs(dx),Math.abs(dy))<12) return;
    if (Math.abs(dx)>Math.abs(dy)*1.35) {
      if (!swipe.horizontal || !swipe.tabs[swipe.index+(dx<0?1:-1)]) return resetPageSwipe();
      swipe.axis='x';
    } else if (Math.abs(dy)>Math.abs(dx)*1.35) {
      if (!swipe.vertical || dy<0 || window.scrollY>1) return resetPageSwipe();
      swipe.axis='y';
    } else return;
  }
  if (event.cancelable) event.preventDefault();
  if (swipe.axis==='x') {
    swipe.distance=dx;
    const offset=Math.min(34,Math.abs(dx)*.24)*Math.sign(dx);
    app.style.setProperty('--tab-swipe-offset',offset+'px');
    app.classList.add('mm-tab-swiping');
  } else {
    swipe.distance=dy;
    pullStatus.textContent=dy>=refreshDistance?t('Release to refresh'):t('Pull down to refresh');
    pullStatus.hidden=dy<12;
  }
},{passive:false});
app.addEventListener('touchend', event=>{
  const swipe=pageSwipe;
  if (!swipe || !Array.from(event.changedTouches).some(touch=>touch.identifier===swipe.id)) return;
  resetPageSwipe();
  if (!canRefreshSession()) return;
  if (swipe.axis==='x' && Math.abs(swipe.distance)>=Math.min(96,Math.max(64,window.innerWidth*.2))) {
    const current=swipe.tabs[swipe.index];
    const destination=swipe.tabs[swipe.index+(swipe.distance<0?1:-1)];
    if (current.isConnected && current.dataset.id===route()) destination?.click();
  } else if (swipe.axis==='y' && swipe.distance>=refreshDistance && window.scrollY<=1) void refreshNow();
},{passive:true});
app.addEventListener('touchcancel',resetPageSwipe,{passive:true});
document.addEventListener('visibilitychange',refreshSession);
window.addEventListener('pageshow',event=>{if(event.persisted)void refreshSession();});
setInterval(refreshSession,60000);
start();
</script>
</body>
</html>
